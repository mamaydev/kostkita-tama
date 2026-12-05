const rupiahFormatter = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

const dateFormatter = new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
    timeZone: 'Asia/Jakarta',
});

const longDateFormatter = new Intl.DateTimeFormat('id-ID', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    timeZone: 'Asia/Jakarta',
});

const dateTimeFormatter = new Intl.DateTimeFormat('id-ID', {
    dateStyle: 'medium',
    timeStyle: 'short',
    timeZone: 'Asia/Jakarta',
});

const monthFormatter = new Intl.DateTimeFormat('id-ID', {
    month: 'long',
    year: 'numeric',
    timeZone: 'Asia/Jakarta',
});

export function formatRupiah(amount: number | null | undefined): string {
    return rupiahFormatter.format(Number(amount ?? 0));
}

export function formatRupiahShort(amount: number | null | undefined): string {
    const value = Number(amount ?? 0);

    if (Math.abs(value) >= 1_000_000_000) {
        return `Rp ${(value / 1_000_000_000).toFixed(1).replace('.', ',')} M`;
    }

    if (Math.abs(value) >= 1_000_000) {
        return `Rp ${(value / 1_000_000).toFixed(1).replace('.', ',')} jt`;
    }

    if (Math.abs(value) >= 1_000) {
        return `Rp ${Math.round(value / 1_000)} rb`;
    }

    return formatRupiah(value);
}

function parseDate(value: string): Date {
    return new Date(value.length === 10 ? `${value}T00:00:00+07:00` : value);
}

export function formatDate(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return dateFormatter.format(parseDate(value));
}

export function formatLongDate(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return longDateFormatter.format(parseDate(value));
}

export function formatDateTime(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return dateTimeFormatter.format(new Date(value));
}

export function formatMonth(value: string | null | undefined): string {
    if (!value) {
        return '—';
    }

    return monthFormatter.format(parseDate(value));
}

export function formatDateRange(
    start: string | null | undefined,
    endExclusive: string | null | undefined,
): string {
    return `${formatDate(start)} – ${formatDate(endExclusive)}`;
}

export function formatNumber(value: number | null | undefined): string {
    return new Intl.NumberFormat('id-ID').format(Number(value ?? 0));
}

export function formatPercent(value: number | null | undefined): string {
    return `${Number(value ?? 0).toLocaleString('id-ID', {
        maximumFractionDigits: 1,
    })}%`;
}

export function whatsappUrl(number: string): string {
    return `https://wa.me/${number.replace(/\D/g, '')}`;
}

export function daysFromToday(value: string): number {
    const target = new Date(`${value}T00:00:00+07:00`).getTime();
    const today = new Date(
        new Date().toLocaleString('en-US', { timeZone: 'Asia/Jakarta' }),
    );
    today.setHours(0, 0, 0, 0);

    return Math.round((target - today.getTime()) / 86_400_000);
}

export const statusLabels: Record<string, string> = {
    active: 'Aktif',
    archived: 'Diarsipkan',
    scheduled: 'Terjadwal',
    completed: 'Selesai',
    terminated: 'Dihentikan',
    pending: 'Menunggu',
    confirmed: 'Dikonfirmasi',
    checked_in: 'Sudah check-in',
    cancelled: 'Dibatalkan',
    no_show: 'Tidak hadir',
    reported: 'Dilaporkan',
    unpaid: 'Belum dibayar',
    partial: 'Dibayar sebagian',
    paid: 'Lunas',
    overdue: 'Terlambat',
    suspended: 'Ditangguhkan',
    rentable: 'Dapat disewakan',
    out_of_service: 'Tidak beroperasi',
    draft: 'Draf',
    approved: 'Disetujui',
    pending_approval: 'Menunggu persetujuan',
    initiated: 'Dimulai',
    settled: 'Diselesaikan',
};

export const statusTones: Record<
    string,
    'success' | 'warning' | 'danger' | 'info' | 'neutral' | 'violet'
> = {
    active: 'success',
    paid: 'success',
    completed: 'success',
    checked_in: 'success',
    rentable: 'success',
    approved: 'success',
    settled: 'success',
    confirmed: 'info',
    scheduled: 'warning',
    pending: 'warning',
    partial: 'warning',
    reported: 'warning',
    pending_approval: 'warning',
    unpaid: 'warning',
    overdue: 'danger',
    cancelled: 'danger',
    no_show: 'danger',
    terminated: 'danger',
    suspended: 'danger',
    out_of_service: 'danger',
    archived: 'neutral',
    draft: 'neutral',
    initiated: 'info',
};

export const methodLabels: Record<string, string> = {
    cash: 'Tunai',
    bank_transfer: 'Transfer bank',
    e_wallet: 'Dompet digital',
    other: 'Lainnya',
};

export function statusLabel(status: string | null | undefined): string {
    if (!status) {
        return '—';
    }

    return statusLabels[status] ?? status.replaceAll('_', ' ');
}

export function statusTone(
    status: string | null | undefined,
): 'success' | 'warning' | 'danger' | 'info' | 'neutral' | 'violet' {
    if (!status) {
        return 'neutral';
    }

    return statusTones[status] ?? 'neutral';
}
