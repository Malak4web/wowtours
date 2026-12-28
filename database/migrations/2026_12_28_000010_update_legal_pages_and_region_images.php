<?php

use App\Models\Destination;
use App\Models\Guide;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        Destination::query()
            ->where('slug', 'makadi-bay')
            ->update(['image' => '/assets/images/w/WowTour-12-paradise-island-reef.webp']);

        Destination::query()
            ->where('slug', 'safaga-hafen')
            ->update(['image' => '/assets/images/w/WowTour-06-red-sea-boat.webp']);

        Guide::query()->updateOrCreate(
            ['slug' => 'impressum'],
            [
                'type' => 'legal',
                'sort_order' => 4,
                'image' => null,
                'is_published' => true,
                'title' => ['de' => 'Impressum', 'en' => 'Legal Notice (Impressum)', 'fr' => 'Mentions légales (Impressum)'],
                'summary' => [
                    'de' => 'Pflichtangaben gemäß § 5 DDG und § 18 Abs. 2 MStV für Wow Tour / WOW Ausflüge (Inhaber: Ahmed Shehata) in Makadi Bay, Hurghada, Ägypten.',
                    'en' => 'Official legal notice (§ 5 DDG) and company registration details for Wow Tour / WOW Ausflüge (Owner: Ahmed Shehata) in Makadi Bay, Hurghada, Egypt.',
                    'fr' => 'Mentions légales officielles (§ 5 DDG) de Wow Tour / WOW Ausflüge (Propriétaire : Ahmed Shehata) à Makadi Bay, Hurghada, Égypte.',
                ],
                'sections' => [
                    'de' => [
                        [
                            'heading' => 'Angaben gemäß § 5 DDG (Digitale-Dienste-Gesetz)',
                            'body' => "WOW Ausflüge / Wow Tour Hurghada\nInhaber & gesetzlich Verantwortlicher: Ahmed Shehata\n16 Makadi Resort, Makadi Bay\nHurghada, Red Sea Governorate, Ägypten\n\nHandelsregister- / Lizenznummer: Registernr. 47425\nSteuernummer (Ägypten): 5/11039/555/3/2",
                        ],
                        [
                            'heading' => 'Kontakt (24/7)',
                            'body' => "Telefon / WhatsApp Ägypten (24/7): +20 102 238 8594\nWhatsApp Deutschland: +49 176 87338564\nBürotelefon Ägypten: +20 109 921 1918\nE-Mail: kontakt@wow-tour.de / kontakt@wow-ausfluege.de\nWebsite: https://wowtoureg.com",
                        ],
                        [
                            'heading' => 'Verantwortlich für den Inhalt nach § 18 Abs. 2 MStV',
                            'body' => "Ahmed Shehata\nWOW Ausflüge / Wow Tour\n16 Makadi Resort, Makadi Bay, Hurghada, Red Sea Governorate, Ägypten",
                        ],
                        [
                            'heading' => 'Verbraucherstreitbeilegung / Universalschlichtungsstelle',
                            'body' => 'Wir sind weder verpflichtet noch bereit, an Streitbeilegungsverfahren vor einer Verbraucherschlichtungsstelle teilzunehmen. Bei Rückfragen oder Anliegen erreichen Sie uns jederzeit direkt unter kontakt@wow-tour.de.',
                        ],
                        [
                            'heading' => 'Haftung für Inhalte, Links & Urheberrecht',
                            'body' => 'Wir prüfen und aktualisieren alle Programme, Preise und Informationen auf dieser Website mit größter Sorgfalt. Für jede Buchung ist stets die individuelle schriftliche Bestätigung per WhatsApp oder E-Mail verbindlich. Trotz sorgfältiger inhaltlicher Kontrolle übernehmen wir keine Haftung für die Inhalte externer Links. Alle Texte, Fotos und Marken-Elemente auf dieser Website unterliegen dem Urheberrecht.',
                        ],
                    ],
                    'en' => [
                        [
                            'heading' => 'Legal Notice pursuant to § 5 DDG (German Digital Services Act)',
                            'body' => "WOW Ausflüge / Wow Tour Hurghada\nOwner & Legally Responsible Director: Ahmed Shehata\n16 Makadi Resort, Makadi Bay\nHurghada, Red Sea Governorate, Egypt\n\nCommercial Registration / License No.: 47425\nTax Registration No. (Egypt): 5/11039/555/3/2",
                        ],
                        [
                            'heading' => 'Contact (24/7)',
                            'body' => "Phone / WhatsApp Egypt (24/7): +20 102 238 8594\nWhatsApp Germany: +49 176 87338564\nOffice Phone Egypt: +20 109 921 1918\nEmail: kontakt@wow-tour.de / kontakt@wow-ausfluege.de\nWebsite: https://wowtoureg.com",
                        ],
                        [
                            'heading' => 'Responsible for Editorial Content (§ 18 Abs. 2 MStV)',
                            'body' => "Ahmed Shehata\n16 Makadi Resort, Makadi Bay, Hurghada, Red Sea Governorate, Egypt",
                        ],
                        [
                            'heading' => 'Liability & Copyright',
                            'body' => 'We carefully maintain all tour descriptions and prices on this website. The individual written confirmation sent via WhatsApp or email is binding for every booking. We assume no liability for the content of external links.',
                        ],
                    ],
                    'fr' => [
                        [
                            'heading' => 'Mentions légales conformément au § 5 DDG',
                            'body' => "WOW Ausflüge / Wow Tour Hurghada\nPropriétaire & responsable légal : Ahmed Shehata\n16 Makadi Resort, Makadi Bay\nHurghada, Gouvernorat de la mer Rouge, Égypte\n\nN° d’enregistrement / licence : 47425\nN° fiscal (Égypte) : 5/11039/555/3/2",
                        ],
                        [
                            'heading' => 'Contact (24/7)',
                            'body' => "Téléphone / WhatsApp Égypte (24/7) : +20 102 238 8594\nWhatsApp Allemagne : +49 176 87338564\nTéléphone bureau Égypte : +20 109 921 1918\nE-mail : kontakt@wow-tour.de / kontakt@wow-ausfluege.de\nSite web : https://wowtoureg.com",
                        ],
                        [
                            'heading' => 'Responsable du contenu éditorial (§ 18 Abs. 2 MStV)',
                            'body' => "Ahmed Shehata\n16 Makadi Resort, Makadi Bay, Hurghada, Gouvernorat de la mer Rouge, Égypte",
                        ],
                        [
                            'heading' => 'Responsabilité & droits d’auteur',
                            'body' => 'Nous vérifions et mettons à jour nos programmes et tarifs avec le plus grand soin. Seule la confirmation écrite individuelle envoyée par WhatsApp ou e-mail fait foi pour chaque réservation.',
                        ],
                    ],
                ],
            ]
        );

        Guide::query()->updateOrCreate(
            ['slug' => 'datenschutz'],
            [
                'type' => 'legal',
                'sort_order' => 5,
                'image' => null,
                'is_published' => true,
                'title' => ['de' => 'Datenschutzerklärung', 'en' => 'Privacy Policy (GDPR)', 'fr' => 'Politique de confidentialité (RGPD)'],
                'summary' => [
                    'de' => 'Umfassende Informationen zur Verarbeitung Ihrer personenbezogenen Daten gemäß DSGVO (EU) 2016/679 und TDDDG bei Wow Tour Hurghada.',
                    'en' => 'Comprehensive information on how Wow Tour Hurghada processes personal data in accordance with EU GDPR (Art. 6, Art. 15–21) and TDDDG.',
                    'fr' => 'Informations complètes sur le traitement de vos données personnelles conformément au RGPD (Art. 6, Art. 15–21) chez Wow Tour Hurghada.',
                ],
                'sections' => [
                    'de' => [
                        [
                            'heading' => '1. Verantwortlicher (Art. 4 Nr. 7 DSGVO)',
                            'body' => "Verantwortlich für die Datenverarbeitung auf dieser Website ist:\n\nWOW Ausflüge / Wow Tour Hurghada\nInhaber: Ahmed Shehata\n16 Makadi Resort, Makadi Bay, Hurghada, Red Sea Governorate, Ägypten\nTelefon / WhatsApp: +20 102 238 8594 · +49 176 87338564\nE-Mail: kontakt@wow-tour.de",
                        ],
                        [
                            'heading' => '2. Allgemeine Hinweise & Rechtsgrundlagen (Art. 6 DSGVO)',
                            'body' => "Wir verarbeiten personenbezogene Daten ausschließlich im Einklang mit der Datenschutz-Grundverordnung (DSGVO) und dem Telekommunikation-Digitale-Dienste-Datenschutz-Gesetz (TDDDG). Je nach Vorgang stützen wir die Verarbeitung auf folgende Rechtsgrundlagen:\n• Einwilligung (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG) – z. B. bei optionalen Analyse-Cookies.\n• Vertragserfüllung und vorvertragliche Anfragen (Art. 6 Abs. 1 lit. b DSGVO) – z. B. Bearbeitung Ihrer Ausflugs- oder Transferanfrage.\n• Rechtliche Verpflichtung (Art. 6 Abs. 1 lit. c DSGVO) – z. B. steuer- und handelsrechtliche Aufbewahrung.\n• Berechtigtes Interesse (Art. 6 Abs. 1 lit. f DSGVO) – z. B. sicherer, stabiler und vor Angriffen geschützter Betrieb unserer Website.\n\nDa unsere Reiseleistungen vor Ort in Ägypten erbracht werden, ist die Übermittlung Ihrer Buchungsdaten nach Ägypten zur Durchführung vorvertraglicher Maßnahmen bzw. zur Vertragserfüllung erforderlich (Art. 49 Abs. 1 lit. b DSGVO).",
                        ],
                        [
                            'heading' => '3. Hosting, Server-Logfiles & Cloudflare (CDN & Sicherheit)',
                            'body' => "Unsere Website nutzt Dienste von Cloudflare (Cloudflare, Inc., 101 Townsend St., San Francisco, CA 94107, USA / Cloudflare Germany GmbH, Rosental 7, 80331 München) als Content Delivery Network (CDN), DDoS-Schutz und Web Application Firewall. Beim Aufruf unserer Seiten werden technisch notwendige Zugriffsdaten (IP-Adresse, Datum und Uhrzeit, aufgerufene URL, Browsertyp, Betriebssystem, Referrer-URL) über Server von Cloudflare geleitet und kurzfristig in Sicherheits- und Server-Logfiles gespeichert.\n\nRechtsgrundlage ist unser berechtigtes Interesse an einer sicheren, schnellen und zuverlässigen Bereitstellung dieser Website (Art. 6 Abs. 1 lit. f DSGVO). Cloudflare ist unter dem EU-US Data Privacy Framework zertifiziert und verwendet EU-Standardvertragsklauseln (SCC). Weitere Informationen finden Sie unter https://www.cloudflare.com/privacypolicy/.",
                        ],
                        [
                            'heading' => '4. Anfrageformular, E-Mail & Buchungsabwicklung',
                            'body' => "Wenn Sie uns über das Anfrageformular auf unserer Website oder per E-Mail kontaktieren, verarbeiten wir die von Ihnen eingegebenen Daten (Name, E-Mail-Adresse, Telefon-/WhatsApp-Nummer, Abholregion, Hotelname, gewünschter Ausflug oder Transfer, Wunschdatum, Personenanzahl sowie Ihre Hinweise) zur Bearbeitung Ihrer Anfrage, Erstellung eines schriftlichen Angebots und Durchführung der gebuchten Leistung.\n\nRechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO (vorvertragliche Maßnahmen / Vertragserfüllung). Ihre Daten werden gelöscht, sobald sie für den Zweck nicht mehr erforderlich sind und keine gesetzlichen Aufbewahrungspflichten entgegenstehen. Eine Weitergabe an unbeteiligte Dritte oder ein Verkauf Ihrer Daten findet niemals statt.",
                        ],
                        [
                            'heading' => '5. Kontaktaufnahme über WhatsApp (Meta Platforms)',
                            'body' => "Wir bieten Ihnen die Möglichkeit, uns direkt über WhatsApp (WhatsApp Ireland Limited, 4 Grand Canal Square, Grand Canal Harbour, Dublin 2, Irland; Mutterkonzern: Meta Platforms, Inc., USA) zu kontaktieren. Wenn Sie einen WhatsApp-Link anklicken oder uns eine Nachricht senden, werden Ihre Telefonnummer, Ihr Profilname, Kommunikationsinhalte sowie Metadaten (Zeitpunkt, Geräteinformationen) durch WhatsApp/Meta verarbeitet. Dabei kann eine Datenübermittlung in die USA stattfinden (Meta Platforms, Inc. ist nach dem EU-US Data Privacy Framework zertifiziert).\n\nDie Nutzung von WhatsApp ist vollständig freiwillig — alternativ können Sie jederzeit unser Online-Anfrageformular oder E-Mail (kontakt@wow-tour.de) nutzen. Rechtsgrundlage ist Ihre Einwilligung (Art. 6 Abs. 1 lit. a DSGVO) sowie die Bearbeitung Ihrer Buchungsanfrage (Art. 6 Abs. 1 lit. b DSGVO). Datenschutzhinweise von WhatsApp: https://www.whatsapp.com/legal/privacy-policy-eea.",
                        ],
                        [
                            'heading' => '6. Einbindung von Google Fonts',
                            'body' => "Zur einheitlichen und gut lesbaren Darstellung unserer Schriftart („Alegreya Sans“) binden wir Webfonts über Server der Google Ireland Limited (Gordon House, Barrow Street, Dublin 4, Irland) bzw. Google LLC (USA) ein (fonts.googleapis.com / fonts.gstatic.com). Beim Aufruf einer Seite lädt Ihr Browser die benötigten Schriftarten in den Browser-Cache. Dabei erhält Google Kenntnis darüber, dass über Ihre IP-Adresse unsere Website aufgerufen wurde.\n\nRechtsgrundlage ist unser berechtigtes Interesse an einer konsistenten, performanten Darstellung unseres Online-Angebots (Art. 6 Abs. 1 lit. f DSGVO). Google LLC ist nach dem EU-US Data Privacy Framework zertifiziert. Weitere Informationen: https://policies.google.com/privacy.",
                        ],
                        [
                            'heading' => '7. Cookies, Google Consent Mode v2 & Webanalyse',
                            'body' => 'Wir setzen auf unserer Website technisch notwendige Speichermechanismen (z. B. zur Speicherung Ihrer Datenschutzauswahl) gemäß § 25 Abs. 2 Nr. 2 TDDDG ein. Optionale Analyse- und Marketing-Dienste (Google Analytics / Google Ads Conversion-Messung über Google Consent Mode v2) sind standardmäßig deaktiviert (ad_storage, ad_user_data, ad_personalization und analytics_storage stehen auf „denied“) und werden erst nach Ihrer ausdrücklichen Einwilligung über das Cookie-Banner aktiviert (Art. 6 Abs. 1 lit. a DSGVO, § 25 Abs. 1 TDDDG). Sie können Ihre Einwilligung jederzeit mit Wirkung für die Zukunft widerrufen, indem Sie die Cookies bzw. den lokalen Speicher Ihres Browsers löschen.',
                        ],
                        [
                            'heading' => '8. Ihre Rechte als betroffene Person (Art. 15–21 & Art. 77 DSGVO)',
                            'body' => "Sie haben gegenüber uns jederzeit folgende Rechte hinsichtlich Ihrer personenbezogenen Daten:\n• Auskunftsrecht (Art. 15 DSGVO): Auskunft über die von uns verarbeiteten Daten.\n• Recht auf Berichtigung (Art. 16 DSGVO): Berichtigung unrichtiger oder Vervollständigung unvollständiger Daten.\n• Recht auf Löschung (Art. 17 DSGVO): Löschung Ihrer gespeicherten Daten, sofern keine gesetzlichen Aufbewahrungspflichten entgegenstehen.\n• Recht auf Einschränkung der Verarbeitung (Art. 18 DSGVO).\n• Recht auf Datenübertragbarkeit (Art. 20 DSGVO): Erhalt Ihrer Daten in einem strukturierten, gängigen und maschinenlesbaren Format.\n• Widerspruchsrecht (Art. 21 DSGVO): Widerspruch gegen Verarbeitungen auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO aus Gründen Ihrer besonderen Situation.\n• Widerrufsrecht (Art. 7 Abs. 3 DSGVO): Jederzeitiger Widerruf einer erteilten Einwilligung mit Wirkung für die Zukunft.\n• Beschwerderecht (Art. 77 DSGVO): Recht auf Beschwerde bei einer zuständigen Datenschutz-Aufsichtsbehörde (z. B. im EU-Mitgliedstaat Ihres gewöhnlichen Aufenthaltsorts).\n\nZur Ausübung Ihrer Rechte genügt eine formlose E-Mail an kontakt@wow-tour.de.",
                        ],
                    ],
                    'en' => [
                        [
                            'heading' => '1. Data Controller (Art. 4(7) GDPR)',
                            'body' => "WOW Ausflüge / Wow Tour Hurghada\nOwner: Ahmed Shehata\n16 Makadi Resort, Makadi Bay, Hurghada, Red Sea Governorate, Egypt\nPhone / WhatsApp: +20 102 238 8594 · +49 176 87338564\nEmail: kontakt@wow-tour.de",
                        ],
                        [
                            'heading' => '2. Legal Bases (Art. 6 GDPR)',
                            'body' => 'We process personal data strictly in accordance with the EU General Data Protection Regulation (GDPR): consent (Art. 6(1)(a) GDPR), performance of a contract or pre-contractual inquiries (Art. 6(1)(b) GDPR), legal obligations (Art. 6(1)(c) GDPR), and legitimate interests in secure website operation (Art. 6(1)(f) GDPR). Data transfer to Egypt is necessary to perform the travel services you request (Art. 49(1)(b) GDPR).',
                        ],
                        [
                            'heading' => '3. Hosting, Server Logs & Cloudflare (CDN & Security)',
                            'body' => 'This website uses Cloudflare (Cloudflare, Inc., USA / Cloudflare Germany GmbH) for content delivery (CDN), DDoS mitigation, and security filtering. Technical access logs (IP address, timestamp, requested URL, browser, referrer) are processed under Art. 6(1)(f) GDPR. Cloudflare participates in the EU-US Data Privacy Framework and uses Standard Contractual Clauses (SCC).',
                        ],
                        [
                            'heading' => '4. Inquiry Form & Email Communication',
                            'body' => 'When you submit our online inquiry form or email us, we store your name, email address, phone/WhatsApp number, hotel, region, preferred date, guest count, and notes exclusively to provide your written quote and coordinate your excursion or airport transfer (Art. 6(1)(b) GDPR). We never sell your data or pass it to unrelated third parties.',
                        ],
                        [
                            'heading' => '5. WhatsApp Communication (Meta Platforms)',
                            'body' => 'Contacting us via WhatsApp (WhatsApp Ireland Limited / Meta Platforms, Inc.) is entirely optional; you may always use our online inquiry form or email instead. When you message us on WhatsApp, Meta processes communication content and metadata (Art. 6(1)(a) & (b) GDPR; EU-US Data Privacy Framework).',
                        ],
                        [
                            'heading' => '6. External Google Fonts',
                            'body' => "To display our typography consistently, this site loads Google Fonts ('Alegreya Sans') from Google Ireland Limited / Google LLC servers (fonts.googleapis.com / fonts.gstatic.com), which transmits your IP address to Google (Art. 6(1)(f) GDPR; EU-US Data Privacy Framework).",
                        ],
                        [
                            'heading' => '7. Cookies & Google Consent Mode v2',
                            'body' => 'Optional analytics and Google Ads cookies are disabled by default (Consent Mode v2: all non-essential storages denied) and are only enabled if you explicitly consent via the cookie banner (Art. 6(1)(a) GDPR). You can withdraw consent at any time by clearing your browser storage.',
                        ],
                        [
                            'heading' => '8. Your GDPR Rights (Art. 15–21 & Art. 77 GDPR)',
                            'body' => 'You have the right to access (Art. 15), rectify (Art. 16), erase (Art. 17), restrict processing (Art. 18), data portability (Art. 20), object to processing (Art. 21), withdraw consent at any time (Art. 7(3)), and lodge a complaint with a supervisory authority (Art. 77 GDPR). Contact us anytime at kontakt@wow-tour.de.',
                        ],
                    ],
                    'fr' => [
                        [
                            'heading' => '1. Responsable du traitement (Art. 4(7) RGPD)',
                            'body' => "WOW Ausflüge / Wow Tour Hurghada\nPropriétaire : Ahmed Shehata\n16 Makadi Resort, Makadi Bay, Hurghada, Gouvernorat de la mer Rouge, Égypte\nTéléphone / WhatsApp : +20 102 238 8594 · +49 176 87338564\nE-mail : kontakt@wow-tour.de",
                        ],
                        [
                            'heading' => '2. Bases légales (Art. 6 RGPD)',
                            'body' => 'Vos données sont traitées conformément au RGPD sur la base de votre consentement (Art. 6(1)(a)), de l’exécution de mesures précontractuelles ou d’un contrat (Art. 6(1)(b)), d’obligations légales (Art. 6(1)(c)) ou de notre intérêt légitime à sécuriser le site (Art. 6(1)(f)). Le transfert vers l’Égypte est nécessaire à la réalisation de vos excursions sur place (Art. 49(1)(b) RGPD).',
                        ],
                        [
                            'heading' => '3. Hébergement & Cloudflare (CDN et sécurité)',
                            'body' => 'Ce site utilise Cloudflare (Cloudflare, Inc. / Cloudflare Germany GmbH) comme CDN et pare-feu de sécurité. Les données techniques de connexion (adresse IP, date/heure, navigateur) sont traitées sur la base de l’Art. 6(1)(f) RGPD (EU-US Data Privacy Framework / clauses contractuelles types).',
                        ],
                        [
                            'heading' => '4. Formulaire de demande & e-mail',
                            'body' => 'Les données saisies dans notre formulaire (nom, e-mail, téléphone/WhatsApp, hôtel, région, date, nombre de personnes, remarques) sont traitées uniquement pour préparer votre devis écrit et organiser votre excursion ou transfert (Art. 6(1)(b) RGPD).',
                        ],
                        [
                            'heading' => '5. Messagerie WhatsApp (Meta Platforms)',
                            'body' => 'L’utilisation de WhatsApp (WhatsApp Ireland Limited / Meta Platforms, Inc.) est facultative ; vous pouvez toujours utiliser notre formulaire en ligne ou l’e-mail. En nous écrivant sur WhatsApp, Meta traite vos données et métadonnées de communication (Art. 6(1)(a) et (b) RGPD).',
                        ],
                        [
                            'heading' => '6. Polices Google Fonts',
                            'body' => 'Ce site charge la police « Alegreya Sans » depuis les serveurs de Google Ireland Limited / Google LLC (fonts.googleapis.com / fonts.gstatic.com), ce qui transmet votre adresse IP à Google (Art. 6(1)(f) RGPD).',
                        ],
                        [
                            'heading' => '7. Cookies & Google Consent Mode v2',
                            'body' => 'Les cookies d’analyse et publicitaires sont désactivés par défaut (Consent Mode v2) et ne sont activés qu’après votre consentement explicite (Art. 6(1)(a) RGPD).',
                        ],
                        [
                            'heading' => '8. Vos droits (Art. 15–21 & Art. 77 RGPD)',
                            'body' => 'Vous disposez des droits d’accès (Art. 15), de rectification (Art. 16), d’effacement (Art. 17), de limitation (Art. 18), de portabilité (Art. 20), d’opposition (Art. 21), de retrait du consentement (Art. 7(3)) et de réclamation auprès d’une autorité de contrôle (Art. 77 RGPD). Écrivez-nous à kontakt@wow-tour.de.',
                        ],
                    ],
                ],
            ]
        );
    }

    public function down(): void
    {
        // Data migration; no destructive rollback required.
    }
};
