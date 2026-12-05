const formatter = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0,
});

/** Format a number as Indonesian Rupiah, e.g. 149000 -> "Rp 149.000". */
export function formatRupiah(value) {
    return formatter.format(Number(value) || 0);
}
