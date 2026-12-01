import api from './api';
import { type PermohonanSurat } from '@/types';

function buildFilename(row: PermohonanSurat): string {
  const nomor = (row.nomor_surat_resmi ?? `surat-${row.id}`).replace(/\//g, '-');
  return `Surat_${row.kode_surat ?? 'SIPESPEK'}_${nomor}.pdf`;
}

/**
 * Unduh PDF surat lewat Axios agar header Authorization ikut terkirim.
 * Link <a href> biasa tidak membawa token JWT sehingga backend menolak dengan 401.
 */
export async function downloadSuratPdf(row: PermohonanSurat): Promise<void> {
  try {
    const res = await api.get<Blob>(`/cetak/${row.id}`, {
      responseType: 'blob',
    });

    const url = URL.createObjectURL(res.data);
    const link = document.createElement('a');
    link.href = url;
    link.download = buildFilename(row);
    document.body.appendChild(link);
    link.click();
    link.remove();
    URL.revokeObjectURL(url);
  } catch (err: unknown) {
    const error = err as { response?: { status?: number; data?: unknown } };

    // Interceptor global sudah menghapus token dan mengarahkan ke /login.
    if (error.response?.status === 401) return;

    let message = 'Gagal mengunduh surat. Silakan coba lagi.';
    const data = error.response?.data;

    if (data instanceof Blob) {
      try {
        const parsed = JSON.parse(await data.text()) as { message?: string };
        if (parsed.message) message = parsed.message;
      } catch {
        // Abaikan jika body error bukan JSON.
      }
    }

    alert(message);
  }
}
