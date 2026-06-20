<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'reference',
        'client_id',
        'contact_phone',
        'team_id',
        'livreur_id',
        'status',
        'type',
        'billing_mode',
        'event_type_id',
        'guests_count',
        'vegetarian_count',
        'allergens',
        'allergic_count',
        'quote_status',
        'quote_amount',
        'quote_note',
        'event_date',
        'delivery_address',
        'notes',
        'total',
    ];

    protected $casts = [
        'event_date' => 'datetime',
        'total' => 'decimal:2',
        'quote_amount' => 'decimal:2',
        'guests_count' => 'integer',
        'vegetarian_count' => 'integer',
        'allergic_count' => 'integer',
    ];

    public const TYPE_MENU = 'menu';
    public const TYPE_EVENT = 'event';

    public const BILLING_AUTO = 'auto';
    public const BILLING_QUOTE = 'quote';

    public const QUOTE_NONE = 'none';
    public const QUOTE_REQUESTED = 'requested';
    public const QUOTE_SUBMITTED = 'submitted';

    public const STATUS_PENDING = 'pending';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_PREPARING = 'preparing';
    public const STATUS_READY = 'ready';
    public const STATUS_DELIVERING = 'delivering';
    public const STATUS_DELIVERED = 'delivered';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    public static array $statusLabels = [
        self::STATUS_PENDING => 'En attente de validation',
        self::STATUS_CONFIRMED => 'Validée',
        self::STATUS_PREPARING => 'En préparation',
        self::STATUS_READY => 'Prête',
        self::STATUS_DELIVERING => 'En cours de livraison',
        self::STATUS_DELIVERED => 'Livrée',
        self::STATUS_COMPLETED => 'Réception confirmée',
        self::STATUS_CANCELLED => 'Annulée',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->reference ??= 'CMD-' . strtoupper(Str::random(8));
        });
    }

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function eventType()
    {
        return $this->belongsTo(EventType::class);
    }

    public function team()
    {
        return $this->belongsTo(User::class, 'team_id');
    }

    public function livreur()
    {
        return $this->belongsTo(User::class, 'livreur_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function statusLabel(): string
    {
        return self::$statusLabels[$this->status] ?? $this->status;
    }

    public function trancheAmount(): float
    {
        return round($this->total / 2, 2);
    }

    public function approvedPaymentsTotal(): float
    {
        return (float) $this->payments->where('status', 'approved')->sum('amount');
    }

    public function hasApprovedTranche(int $tranche): bool
    {
        return $this->payments
            ->where('tranche', $tranche)
            ->where('status', 'approved')
            ->isNotEmpty();
    }

    public function isEditableByClient(): bool
    {
        // Modifiable tant qu'elle est en attente et qu'un devis n'a pas été soumis.
        return $this->status === self::STATUS_PENDING
            && ! ($this->isQuoteMode() && $this->quote_status === self::QUOTE_SUBMITTED);
    }

    public function isQuoteMode(): bool
    {
        return $this->billing_mode === self::BILLING_QUOTE;
    }

    /** Le devis a été demandé mais pas encore soumis par l'admin. */
    public function isAwaitingQuote(): bool
    {
        return $this->isQuoteMode() && $this->quote_status !== self::QUOTE_SUBMITTED;
    }

    /** La commande est chiffrée et payable (montant défini, devis soumis le cas échéant). */
    public function isPayable(): bool
    {
        return ! $this->isAwaitingQuote() && (float) $this->total > 0;
    }

    /**
     * Conditions (B) pour accuser réception :
     * livraison confirmée par le livreur ET 2ème tranche approuvée.
     */
    public function canConfirmReception(): bool
    {
        return $this->status === self::STATUS_DELIVERED
            && $this->hasApprovedTranche(2);
    }

    /** Une équipe a déjà été attribuée à cette commande. */
    public function isAssignedToTeam(): bool
    {
        return ! is_null($this->team_id);
    }

    /** Un livreur a déjà été délégué à cette commande. */
    public function isDelegatedToLivreur(): bool
    {
        return ! is_null($this->livreur_id);
    }

    /**
     * Commande finalisée : terminée (réception confirmée) ou annulée.
     * Aucune opération possible hormis la consultation de l'historique.
     */
    public function isFinalized(): bool
    {
        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CANCELLED], true);
    }

    /**
     * Marque la commande comme terminée dès que la livraison est confirmée
     * ET la 2ème tranche approuvée. Idempotent : ne fait rien si déjà finalisée.
     *
     * @return bool true si la commande vient d'être marquée terminée.
     */
    public function maybeComplete(): bool
    {
        if ($this->status === self::STATUS_DELIVERED && $this->hasApprovedTranche(2)) {
            $this->update(['status' => self::STATUS_COMPLETED]);

            return true;
        }

        return false;
    }
}
