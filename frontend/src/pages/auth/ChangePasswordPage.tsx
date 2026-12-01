import { useState } from 'react';
import { Eye, EyeOff, KeyRound, Loader2, ShieldAlert, ShieldCheck } from 'lucide-react';
import { DashboardLayout } from '@/components/DashboardLayout';
import { useAuth } from '@/contexts/AuthContext';
import api from '@/lib/api';
import { type ApiResponse } from '@/types';

interface ChangePasswordResponse {
  message?: string;
}

export default function ChangePasswordPage() {
  const { user, updateUser } = useAuth();
  const [currentPassword, setCurrentPassword] = useState('');
  const [newPassword, setNewPassword] = useState('');
  const [confirmPassword, setConfirmPassword] = useState('');
  const [showCurrent, setShowCurrent] = useState(false);
  const [showNew, setShowNew] = useState(false);
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');
    setSuccess('');

    if (!currentPassword || !newPassword || !confirmPassword) {
      setError('Semua kolom password wajib diisi.');
      return;
    }
    if (newPassword.length < 6) {
      setError('Password baru minimal 6 karakter.');
      return;
    }
    if (newPassword !== confirmPassword) {
      setError('Konfirmasi password baru tidak cocok.');
      return;
    }
    if (newPassword === currentPassword) {
      setError('Password baru harus berbeda dari password lama.');
      return;
    }

    try {
      setIsLoading(true);
      const res = await api.post<ApiResponse<ChangePasswordResponse>>('/auth/change-password', {
        current_password: currentPassword,
        new_password: newPassword,
        confirm_password: confirmPassword,
      });
      setSuccess(res.data.message || 'Password berhasil diubah.');
      setCurrentPassword('');
      setNewPassword('');
      setConfirmPassword('');
      updateUser({ password_is_default: false });
    } catch (err: unknown) {
      const e = err as { response?: { data?: { message?: string } } };
      setError(e.response?.data?.message ?? 'Gagal mengubah password. Silakan coba lagi.');
    } finally {
      setIsLoading(false);
    }
  };

  const inputClass =
    'w-full border border-slate-200 rounded-xl px-3 py-2.5 pr-11 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-400 transition-all';

  const passwordField = (
    id: string,
    label: string,
    value: string,
    onChange: (value: string) => void,
    show: boolean,
    toggle: () => void,
  ) => (
    <div>
      <label htmlFor={id} className="block text-slate-600 text-sm font-medium mb-1.5">
        {label} <span className="text-red-500">*</span>
      </label>
      <div className="relative">
        <input
          id={id}
          type={show ? 'text' : 'password'}
          value={value}
          onChange={(e) => onChange(e.target.value)}
          className={inputClass}
          autoComplete={id === 'current_password' ? 'current-password' : 'new-password'}
          disabled={isLoading}
        />
        <button
          type="button"
          onClick={toggle}
          className="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 transition-colors"
          aria-label={show ? 'Sembunyikan password' : 'Tampilkan password'}
        >
          {show ? <EyeOff size={17} /> : <Eye size={17} />}
        </button>
      </div>
    </div>
  );

  return (
    <DashboardLayout>
      <div className="max-w-xl mx-auto space-y-5">
        <div>
          <h2 className="text-slate-800 font-bold text-2xl">Ganti Password</h2>
          <p className="text-slate-500 text-sm mt-1">
            Amankan akun Anda dengan mengganti password secara berkala.
          </p>
        </div>

        {user?.password_is_default && (
          <div className="flex items-start gap-3 bg-amber-50 border border-amber-200 rounded-2xl p-4">
            <ShieldAlert size={20} className="text-amber-600 flex-shrink-0 mt-0.5" />
            <div>
              <p className="text-amber-800 text-sm font-semibold">Anda masih memakai password awal.</p>
              <p className="text-amber-700 text-xs mt-1">
                Password awal (<span className="font-mono">warga123</span>) diketahui banyak orang.
                Segera ganti dengan password pribadi yang sulit ditebak.
              </p>
            </div>
          </div>
        )}

        <div className="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
          {error && (
            <div className="bg-red-50 border border-red-200 rounded-xl p-3 text-red-600 text-sm mb-5">
              {error}
            </div>
          )}
          {success && (
            <div className="flex items-start gap-2 bg-emerald-50 border border-emerald-200 rounded-xl p-3 text-emerald-700 text-sm mb-5">
              <ShieldCheck size={17} className="flex-shrink-0 mt-0.5" />
              <span>{success}</span>
            </div>
          )}

          <form onSubmit={handleSubmit} className="space-y-4">
            {passwordField(
              'current_password',
              'Password Lama',
              currentPassword,
              setCurrentPassword,
              showCurrent,
              () => setShowCurrent((v) => !v),
            )}
            {passwordField(
              'new_password',
              'Password Baru',
              newPassword,
              setNewPassword,
              showNew,
              () => setShowNew((v) => !v),
            )}
            {passwordField(
              'confirm_password',
              'Konfirmasi Password Baru',
              confirmPassword,
              setConfirmPassword,
              showNew,
              () => setShowNew((v) => !v),
            )}

            <p className="text-xs text-slate-500">
              Minimal 6 karakter. Gunakan kombinasi huruf dan angka yang tidak mudah ditebak.
            </p>

            <button
              type="submit"
              disabled={isLoading}
              className="w-full bg-gradient-to-r from-emerald-500 to-teal-600 text-white py-2.5 rounded-xl text-sm font-semibold hover:shadow-lg hover:shadow-emerald-500/30 transition-all flex items-center justify-center gap-2 disabled:opacity-60"
            >
              {isLoading ? (
                <><Loader2 size={15} className="animate-spin" /> Menyimpan...</>
              ) : (
                <><KeyRound size={15} /> Simpan Password Baru</>
              )}
            </button>
          </form>
        </div>
      </div>
    </DashboardLayout>
  );
}
