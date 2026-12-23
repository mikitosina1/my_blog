import './LegalPages.scss';
import tr from '@/services/TranslationService';
import type {ReactNode} from 'react';

// TODO(legal): Before public release, replace every bracketed placeholder in
// lang/{de,en,ru}/legal.php. Confirm the operator's name/address, DPO status,
// hosting and mail/Reverb providers, logging and retention periods, legal bases,
// recipients, transfer details, and the competent supervisory authority.
// Recheck the enabled modules and remove the visible draft notice after review.

type LegalPage = 'impressum' | 'privacy';

function tx(key: string): string {
    return tr.t(`legal.${key}`);
}

function DraftNotice() {
    return (
        <aside className="legal-page__draft" role="note">
            <strong>{tx('draft_title')}</strong>
            <p>{tx('draft_text')}</p>
        </aside>
    );
}

function Section({title, children}: {title: string; children: ReactNode}) {
    return <section><h2>{tx(title)}</h2>{children}</section>;
}

function Impressum() {
    return (
        <>
            <h1>{tx('impressum_title')}</h1>
            <DraftNotice />
            <Section title="impressum_law">
                <p><strong>{tx('operator_name')}</strong></p>
                <p>{tx('postal_address')}</p>
                <p>{tx('email_label')}: <a href="mailto:mikitosina27@gmail.com">mikitosina27@gmail.com</a></p>
            </Section>
            <Section title="editorial_title"><p>{tx('editorial_person')}</p></Section>
            <Section title="project_note_title"><p>{tx('project_note')}</p></Section>
            <p className="legal-page__source">{tx('impressum_source')} <a href="https://www.gesetze-im-internet.de/ddg/__5.html">§ 5 DDG</a>.</p>
        </>
    );
}

function Privacy() {
    return (
        <>
            <h1>{tx('privacy_title')}</h1>
            <DraftNotice />
            <Section title="controller_title">
                <p>{tx('operator_name')}</p>
                <p>{tx('postal_address')}</p>
                <p>{tx('email_label')}: <a href="mailto:mikitosina27@gmail.com">mikitosina27@gmail.com</a></p>
                <p>{tx('dpo')}</p>
            </Section>
            <Section title="purpose_title">
                <p>{tx('purpose_text')}</p>
                <p>{tx('disclaimer_effect')}</p>
            </Section>
            <Section title="hosting_title">
                <p>{tx('hosting_provider')}</p>
                <p>{tx('hosting_logs')}</p>
                <p>{tx('hosting_contract')}</p>
            </Section>
            <Section title="cookies_title">
                <p>{tx('cookies_session')}</p>
                <p>{tx('cookies_theme')}</p>
                <p>{tx('cookies_future')}</p>
            </Section>
            <Section title="account_title">
                <p>{tx('account_data')}</p>
                <p>{tx('account_basis_retention')}</p>
            </Section>
            <Section title="health_title">
                <p>{tx('health_data')}</p>
                <p>{tx('health_requirements')}</p>
                <p>{tx('health_no_advice')}</p>
            </Section>
            <Section title="chat_title">
                <p>{tx('chat_data')}</p>
                <p>{tx('chat_retention')}</p>
            </Section>
            <Section title="external_title"><p>{tx('external_text')}</p></Section>
            <Section title="rights_title">
                <p>{tx('rights_text')}</p>
                <p>{tx('authority')}</p>
            </Section>
            <Section title="security_title"><p>{tx('security_text')}</p></Section>
            <p className="legal-page__source">{tx('privacy_source')} <a href="https://eur-lex.europa.eu/eli/reg/2016/679/oj">{tx('gdpr')}</a> {tx('and')} <a href="https://www.gesetze-im-internet.de/ttdsg/__25.html">§ 25 TDDDG</a>.</p>
        </>
    );
}

export default function LegalPages({page}: {page: LegalPage}) {
    return <article className="legal-page">{page === 'impressum' ? <Impressum/> : <Privacy/>}</article>;
}
