import { useEffect, useState, type ReactNode, type SubmitEvent } from 'react';
import { Link, useNavigate } from 'react-router-dom';
import axios from 'axios';

import api from '@/services/ApiClient';
import { useAuth } from '@/app/providers/AuthProvider';
import tr from '@/services/TranslationService';

import './auth-pages.scss';

type Errors = Record<string, string[]>;

const translationKeys: Record<string, string> = {
    login_title: 'auth.login_title',
    register_title: 'auth.register_title',
    profile_title: 'auth.profile_information',
    email: 'auth.email',
    email_placeholder: 'auth.email_placeholder',
    password: 'auth.password_label',
    password_placeholder: 'auth.password_placeholder',
    remember: 'auth.remember',
    sign_in: 'auth.sign_in',
    signing_in: 'auth.signing_in',
    register: 'auth.register',
    first_name: 'auth.name',
    last_name: 'auth.surname',
    date_of_birth: 'auth.date_of_birth',
    optional: 'auth.optional',
    confirm_password: 'auth.confirm_password',
    create_account: 'auth.create_account',
    creating_account: 'auth.creating_account',
    photo: 'auth.photo',
    save_profile: 'auth.save',
    saving: 'auth.save',
    login_error: 'auth.failed',
    register_error: 'auth.failed',
    save_error: 'auth.failed',
    profile_tab: 'auth.profile_information',
    password_tab: 'auth.update_password',
    current_password: 'auth.current_password',
    new_password: 'auth.new_password',
    update_password: 'auth.update_password',
    password_updated: 'auth.password_updated',
    password_error: 'auth.password_error',
    email_unverified: 'auth.email_unverified',
    resend_verification: 'auth.email_verification_resend',
    verification_sent: 'auth.email_verification_sent',
    verification_error: 'auth.email_verification_error',
    settings_title: 'auth.settings_title',
    delete_account_error: 'auth.delete_account_error',
    delete_account: 'auth.delete_account',
    delete_account_warning: 'auth.delete_account_warning_message',
    delete_account_confirm: 'auth.delete_account_warning_message2',
};
const t = (key: string) => tr.t(translationKeys[key] ?? key);

function AuthCard({ title, children }: { title: string; children: ReactNode }) {
    return (
        <section className="account-page">
            <div className="account-card">
                <h1>{title}</h1>
                {children}
            </div>
        </section>
    );
}

function Errors({ errors }: { errors: Errors }) {
    const entries = Object.entries(errors);

    if (!entries.length) {
        return null;
    }

    return (
        <div className="account-errors">
            {entries.map(([field, messages]) => (
                <p key={field}>{messages[0]}</p>
            ))}
        </div>
    );
}

export function LoginPage() {
    const navigate = useNavigate();
    const { refreshUser } = useAuth();
    const [errors, setErrors] = useState<Errors>({});
    const [busy, setBusy] = useState(false);

    async function submit(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        setBusy(true);
        setErrors({});

        const values = Object.fromEntries(new FormData(event.currentTarget));

        try {
            await api.post('/api/v1/auth/login', values);
            await refreshUser();
            navigate('/');
        } catch (error) {
            setErrors(
                axios.isAxiosError(error)
                    ? error.response?.data?.errors ?? {
                          form: [error.response?.data?.message ?? t('login_error')],
                      }
                    : { form: [t('login_error')] },
            );
        } finally {
            setBusy(false);
        }
    }

    return (
        <AuthCard title={t('login_title')}>
            <form className="account-form" onSubmit={submit}>
                <label>
                    {t('email')}
                    <input
                        name="email"
                        type="email"
                        placeholder={t('email_placeholder')}
                        autoComplete="email"
                        required
                    />
                </label>
                <label>
                    {t('password')}
                    <input
                        name="password"
                        type="password"
                        placeholder={t('password_placeholder')}
                        autoComplete="current-password"
                        required
                    />
                </label>
                <label className="account-check">
                    <input name="remember" type="checkbox" value="1" /> {t('remember')}
                </label>
                <Errors errors={errors} />
                <button disabled={busy}>
                    {busy ? t('signing_in') : t('sign_in')}
                </button>
                <p>
                    {t('auth.no_account')} <Link to="/register">{t('register')}</Link>
                </p>
            </form>
        </AuthCard>
    );
}

export function RegisterPage() {
    const navigate = useNavigate();
    const { refreshUser } = useAuth();
    const [errors, setErrors] = useState<Errors>({});
    const [busy, setBusy] = useState(false);

    async function submit(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        setBusy(true);
        setErrors({});

        const form = new FormData(event.currentTarget);

        try {
            await api.post('/api/v1/auth/register', form);
            await refreshUser();
            navigate('/');
        } catch (error) {
            setErrors(
                axios.isAxiosError(error)
                    ? error.response?.data?.errors ?? {
                          form: [error.response?.data?.message ?? t('register_error')],
                      }
                    : { form: [t('register_error')] },
            );
        } finally {
            setBusy(false);
        }
    }

    return (
        <AuthCard title={t('register_title')}>
            <form className="account-form" onSubmit={submit}>
                <div className="account-grid">
                    <label>
                        {t('first_name')}
                        <input name="name" autoComplete="given-name" required minLength={3} />
                    </label>
                    <label>
                        {t('last_name')}
                        <input name="lastname" autoComplete="family-name" />
                    </label>
                </div>
                <label>
                    {t('date_of_birth')} <span>({t('optional')})</span>
                    <input name="date_of_birth" type="date" />
                </label>
                <label>
                    {t('email')}
                    <input
                        name="email"
                        type="email"
                        placeholder={t('email_placeholder')}
                        autoComplete="email"
                        required
                    />
                </label>
                <label>
                    {t('password')}
                    <input name="password" type="password" autoComplete="new-password" required />
                </label>
                <label>
                    {t('confirm_password')}
                    <input
                        name="password_confirmation"
                        type="password"
                        autoComplete="new-password"
                        required
                    />
                </label>
                <Errors errors={errors} />
                <button disabled={busy}>
                    {busy ? t('creating_account') : t('create_account')}
                </button>
                <p>
                    {t('auth.has_account')} <Link to="/login">{t('sign_in')}</Link>
                </p>
            </form>
        </AuthCard>
    );
}

export function ProfilePage() {
    const { user, isLoading, refreshUser } = useAuth();
    const navigate = useNavigate();
    const [errors, setErrors] = useState<Errors>({});
    const [busy, setBusy] = useState(false);
    const [preview, setPreview] = useState<string | null>(null);

    useEffect(() => {
        if (!isLoading && !user) {
            navigate('/login');
        }
    }, [isLoading, user, navigate]);

    if (isLoading || !user) {
        return null;
    }

    async function submit(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        setBusy(true);
        setErrors({});

        const form = new FormData(event.currentTarget);
        form.append('_method', 'PATCH');

        try {
            await api.post('/api/v1/me', form);
            await refreshUser();
            setPreview(null);
        } catch (error) {
            setErrors(
                axios.isAxiosError(error)
                    ? error.response?.data?.errors ?? {
                          form: [error.response?.data?.message ?? t('save_error')],
                      }
                    : { form: [t('save_error')] },
            );
        } finally {
            setBusy(false);
        }
    }

    return (
        <AuthCard title={t('profile_title')}>
            <form
                className="account-form"
                onSubmit={submit}
                encType="multipart/form-data"
            >
                <div className="account-avatar">
                    <img
                        src={preview ?? user.profile_photo ?? '/images/defUser.jpg'}
                        alt=""
                    />
                    <label>
                        {t('photo')}
                        <input
                            name="profile_photo"
                            type="file"
                            accept="image/jpeg,image/png,image/gif"
                            onChange={(event) =>
                                setPreview(
                                    event.target.files?.[0]
                                        ? URL.createObjectURL(event.target.files[0])
                                        : null,
                                )
                            }
                        />
                    </label>
                </div>
                <label>
                    {t('first_name')}
                    <input name="name" defaultValue={user.name} required />
                </label>
                <label>
                    {t('last_name')}
                    <input name="lastname" defaultValue={user.lastname} />
                </label>
                <label>
                    {t('email')}
                    <input
                        name="email"
                        type="email"
                        defaultValue={user.email}
                        required
                    />
                </label>
                <label>
                    {t('date_of_birth')}
                    <input
                        name="date_of_birth"
                        type="date"
                        defaultValue={user.date_of_birth ?? ''}
                    />
                </label>
                <Errors errors={errors} />
                <button disabled={busy}>
                    {busy ? t('saving') : t('save_profile')}
                </button>
            </form>
        </AuthCard>
    );
}

export function SettingsPage() {
    const {user, isLoading} = useAuth();
    const navigate = useNavigate();
    const [errors, setErrors] = useState<Errors>({});
    const [busy, setBusy] = useState(false);
    const [notice, setNotice] = useState('');
    const [verificationNotice, setVerificationNotice] = useState('');
    const [deleteErrors, setDeleteErrors] = useState<Errors>({});
    const [deleteBusy, setDeleteBusy] = useState(false);

    useEffect(() => { if (!isLoading && !user) navigate('/login'); }, [isLoading, user, navigate]);
    if (isLoading || !user) return null;

    async function updatePassword(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        setBusy(true); setErrors({}); setNotice('');
        const form = event.currentTarget;
        try {
            await api.put('/password', Object.fromEntries(new FormData(form)));
            form.reset();
            setNotice(t('password_updated'));
        } catch (error) {
            setErrors(axios.isAxiosError(error) ? error.response?.data?.errors ?? {form: [t('password_error')]} : {form: [t('password_error')]});
        } finally { setBusy(false); }
    }

    async function resendVerification() {
        try {
            await api.post('/email/verification-notification');
            setVerificationNotice(t('verification_sent'));
        } catch { setErrors({form: [t('verification_error')]}); }
    }

    async function deleteAccount(event: SubmitEvent<HTMLFormElement>) {
        event.preventDefault();
        if (!window.confirm(t('delete_account_confirm'))) return;
        setDeleteBusy(true);
        setDeleteErrors({});
        try {
            await api.delete('/api/v1/me', {data: Object.fromEntries(new FormData(event.currentTarget))});
            window.location.href = '/';
        } catch (error) {
            setDeleteErrors(axios.isAxiosError(error) ? error.response?.data?.errors ?? {form: [t('delete_account_error')]} : {form: [t('delete_account_error')]});
        } finally { setDeleteBusy(false); }
    }

    return <AuthCard title={tr.t('auth.security_title')}>
        {!user.email_verified && <div className="account-notice" role="status"><span>{t('email_unverified')}</span><button type="button" onClick={() => void resendVerification()}>{t('resend_verification')}</button>{verificationNotice && <p>{verificationNotice}</p>}</div>}
        <form className="account-form" onSubmit={updatePassword}>
            <label>{t('current_password')}<input name="current_password" type="password" autoComplete="current-password" required /></label>
            <label>{t('new_password')}<input name="password" type="password" autoComplete="new-password" required /></label>
            <label>{t('confirm_password')}<input name="password_confirmation" type="password" autoComplete="new-password" required /></label>
            <Errors errors={errors}/>
            {notice && <p className="account-notice" role="status">{notice}</p>}
            <button disabled={busy}>{busy ? t('saving') : t('update_password')}</button>
        </form>
        <section className="account-danger-zone">
            <h2>{t('delete_account')}</h2>
            <p>{t('delete_account_warning')}</p>
            <form className="account-form" onSubmit={deleteAccount}>
                <label>{t('current_password')}<input name="password" type="password" autoComplete="current-password" required /></label>
                <Errors errors={deleteErrors}/>
                <button className="account-danger-button" disabled={deleteBusy}>{deleteBusy ? t('saving') : t('delete_account')}</button>
            </form>
        </section>
    </AuthCard>;
}
