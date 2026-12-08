<?php

namespace App\Support;

use App\Models\Inquiry;

/**
 * One place for how an inquiry status looks: its colour, icon and the
 * CSS class of its pill. Also holds the credibility levels. Views read
 * from here instead of keeping their own copies.
 */
class InquiryStatus
{
    /** Status => [colour, Bootstrap icon]. Order follows Inquiry::STATUSES. */
    const META = [
        'Received'           => ['color' => '#64748B', 'icon' => 'bi-inbox'],
        'Quotation Required' => ['color' => '#D97706', 'icon' => 'bi-file-earmark-text'],
        'Quotation Sent'     => ['color' => '#2991FB', 'icon' => 'bi-send'],
        'Pending'            => ['color' => '#CA8A04', 'icon' => 'bi-hourglass-split'],
        'Not Responding'     => ['color' => '#EA580C', 'icon' => 'bi-telephone-x'],
        'In Progress'        => ['color' => '#0891B2', 'icon' => 'bi-arrow-repeat'],
        'Completed'          => ['color' => '#059669', 'icon' => 'bi-check-circle'],
        'Cancelled'          => ['color' => '#DC2626', 'icon' => 'bi-x-circle'],
    ];

    /** Credibility levels, lowest first: [minimum %, label, colour]. */
    const CREDIBILITY = [
        [0,  'Low',  '#DC2626'],
        [30, 'Fair', '#D97706'],
        [50, 'Good', '#2991FB'],
        [80, 'High', '#059669'],
    ];

    /** Inquiry source => Bootstrap icon. */
    const SOURCES = [
        'Facebook'   => 'bi-facebook',
        'Email'      => 'bi-envelope',
        'WhatsApp'   => 'bi-whatsapp',
        'Phone Call' => 'bi-telephone',
        'Website'    => 'bi-globe2',
        'Other'      => 'bi-three-dots',
    ];

    /** Follow-up contact type => [label, icon, colour]. */
    const CONTACTS = [
        'phone'    => ['Phone call', 'bi-telephone', '#2991FB'],
        'email'    => ['Email', 'bi-envelope', '#7C3AED'],
        'whatsapp' => ['WhatsApp', 'bi-whatsapp', '#16A34A'],
        'other'    => ['Meeting / other', 'bi-people', '#64748B'],
    ];

    public static function sourceIcon(?string $source): string
    {
        return self::SOURCES[$source] ?? 'bi-question-circle';
    }

    /** @return array{label: string, icon: string, color: string} */
    public static function contact(?string $type): array
    {
        $key = strtolower(trim((string) $type));
        [$label, $icon, $color] = self::CONTACTS[$key] ?? [ucfirst($key ?: 'Contact'), 'bi-chat-dots', '#64748B'];

        return ['label' => $label, 'icon' => $icon, 'color' => $color];
    }

    /** Digits only, for wa.me and tel: links. */
    public static function phoneDigits(?string $phone): string
    {
        return preg_replace('/[^0-9]/', '', (string) $phone);
    }

    /** Up to two initials from a name. */
    public static function initials(?string $name): string
    {
        $name = preg_replace('/^(dr|mr|mrs|ms|engr)\.?\s+/i', '', trim((string) $name));
        $parts = preg_split('/[\s\-]+/', $name, -1, PREG_SPLIT_NO_EMPTY);

        return mb_strtoupper(implode('', array_map(fn ($w) => mb_substr($w, 0, 1), array_slice($parts, 0, 2)))) ?: '?';
    }

    /** All statuses in their usual order. */
    public static function all(): array
    {
        return Inquiry::STATUSES;
    }

    public static function color(?string $status): string
    {
        return self::META[$status]['color'] ?? self::META['Received']['color'];
    }

    public static function icon(?string $status): string
    {
        return self::META[$status]['icon'] ?? 'bi-circle';
    }

    /** Legacy badge class used by the old stylesheet. */
    public static function badgeClass(?string $status): string
    {
        return Inquiry::STATUS_BADGE_CLASSES[$status] ?? 'badge-received';
    }

    /** @return array{label: string, color: string} */
    public static function credibility($value): array
    {
        $value = (int) ($value ?? 0);
        $level = self::CREDIBILITY[0];
        foreach (self::CREDIBILITY as $candidate) {
            if ($value >= $candidate[0]) {
                $level = $candidate;
            }
        }

        return ['label' => $level[1], 'color' => $level[2]];
    }
}
