<?php
// lang/de/pages/static/privacy.php

return [
    'title' => 'Datenschutzerklärung',
    'subtitle' => 'Wie wir Ihre Informationen schützen',
    'last_updated' => 'Zuletzt aktualisiert: :date',
    'confidential_stamp' => 'VERTRAULICH',

    'sections' => [
        'information_collect' => [
            'title' => 'Informationen, Die Wir Sammeln',
            'content' => 'Als Ermittler der Wahrheit sammeln wir nur die Informationen, die zur Bereitstellung unserer Dienste erforderlich sind:',
            'items' => [
                [
                    'label' => 'Persönliche Informationen:',
                    'text' => 'Name und E-Mail-Adresse, wenn Sie sich anmelden oder kommentieren.',
                ],
                [
                    'label' => 'Falldaten:',
                    'text' => 'Informationen, die Sie freiwillig in Ermittlungsnotizen teilen.',
                ],
                [
                    'label' => 'Technische Daten:',
                    'text' => 'IP-Adresse, Browsertyp und Geräteinformationen aus Sicherheitsgründen.',
                ],
            ],
        ],
        'how_we_use' => [
            'title' => 'Wie Wir Ihre Informationen Verwenden',
            'content' => 'Ihre Informationen helfen uns, das Rätsel zu lösen, welche Inhalte Sie bevorzugen:',
            'items' => [
                'Zur Bereitstellung und Aufrechterhaltung unseres Dienstes',
                'Um Sie über neue Fälle und Entwicklungen zu benachrichtigen',
                'Zur Verbesserung unserer Ermittlungstechniken',
                'Zum Schutz vor betrügerischen Aktivitäten',
            ],
        ],
        'data_protection' => [
            'title' => 'Datenschutz',
            'content' => 'Wir setzen modernste Sicherheitsmaßnahmen ein, die den sensibelsten Ermittlungen würdig sind:',
            'items' => [
                '256-Bit-Verschlüsselung für alle Datenübertragungen',
                'Regelmäßige Sicherheitsaudits',
                'Strenge Zugriffskontrollen',
                'Anonyme Daten für Forschungszwecke',
            ],
        ],
        'cookies' => [
            'title' => 'Cookies',
            'content' => 'Wie Hinweise an einem Tatort helfen uns Cookies, Ihren Weg zu verstehen:',
            'description' => 'Wir verwenden essenzielle Cookies für die Funktionalität der Website und optionale Analyse-Cookies zur Verbesserung unserer Inhalte. Sie können Cookies in Ihren Browsereinstellungen deaktivieren, aber einige Funktionen funktionieren möglicherweise nicht ordnungsgemäß.',
        ],
        'third_party' => [
            'title' => 'Links zu Drittanbietern',
            'content' => 'Unsere Fallakten können Links zu externen Beweisen enthalten. Wir sind nicht verantwortlich für die Datenschutzpraktiken dieser externen Websites.',
        ],
        'your_rights' => [
            'title' => 'Ihre Rechte',
            'content' => 'Sie haben das Recht:',
            'items' => [
                'Auf Ihre persönlichen Daten zuzugreifen',
                'Ungenaue Informationen zu korrigieren',
                'Die Löschung Ihrer Daten zu beantragen',
                'Sich von Kommunikationen abzumelden',
            ],
        ],
        'contact' => [
            'title' => 'Kontaktieren Sie Uns',
            'content' => 'Für datenschutzbezogene Anfragen kontaktieren Sie unseren Datenschutzbeauftragten:',
            'email_label' => 'E-Mail:',
            'email_value' => 'privacy@crimechronicles.com',
            'response_time_label' => 'Antwortzeit:',
            'response_time_value' => 'Innerhalb von 48 Stunden',
        ],
    ],
];