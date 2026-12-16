<?php
// lang/da/validation.php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'accepted' => 'Feltet :attribute skal accepteres.',
    'accepted_if' => 'Feltet :attribute skal accepteres, når :other er :value.',
    'active_url' => 'Feltet :attribute skal være en gyldig URL.',
    'after' => 'Feltet :attribute skal være en dato efter :date.',
    'after_or_equal' => 'Feltet :attribute skal være en dato efter eller lig med :date.',
    'alpha' => 'Feltet :attribute må kun indeholde bogstaver.',
    'alpha_dash' => 'Feltet :attribute må kun indeholde bogstaver, tal, bindestreger og understregninger.',
    'alpha_num' => 'Feltet :attribute må kun indeholde bogstaver og tal.',
    'any_of' => 'Feltet :attribute er ugyldigt.',
    'array' => 'Feltet :attribute skal være en liste.',
    'ascii' => 'Feltet :attribute må kun indeholde alfanumeriske tegn og symboler på én byte.',
    'before' => 'Feltet :attribute skal være en dato før :date.',
    'before_or_equal' => 'Feltet :attribute skal være en dato før eller lig med :date.',
    'between' => [
        'array' => 'Feltet :attribute skal have mellem :min og :max elementer.',
        'file' => 'Feltet :attribute skal være mellem :min og :max kilobytes.',
        'numeric' => 'Feltet :attribute skal være mellem :min og :max.',
        'string' => 'Feltet :attribute skal være mellem :min og :max tegn.',
    ],
    'boolean' => 'Feltet :attribute skal være sandt eller falsk.',
    'can' => 'Feltet :attribute indeholder en uautoriseret værdi.',
    'confirmed' => 'Bekræftelsen af feltet :attribute stemmer ikke overens.',
    'contains' => 'Feltet :attribute mangler en påkrævet værdi.',
    'current_password' => 'Adgangskoden er forkert.',
    'date' => 'Feltet :attribute skal være en gyldig dato.',
    'date_equals' => 'Feltet :attribute skal være en dato lig med :date.',
    'date_format' => 'Feltet :attribute skal matche formatet :format.',
    'decimal' => 'Feltet :attribute skal have :decimal decimaler.',
    'declined' => 'Feltet :attribute skal afvises.',
    'declined_if' => 'Feltet :attribute skal afvises, når :other er :value.',
    'different' => 'Felterne :attribute og :other skal være forskellige.',
    'digits' => 'Feltet :attribute skal have :digits cifre.',
    'digits_between' => 'Feltet :attribute skal have mellem :min og :max cifre.',
    'dimensions' => 'Feltet :attribute har ugyldige billedmål.',
    'distinct' => 'Feltet :attribute har en duplikeret værdi.',
    'doesnt_contain' => 'Feltet :attribute må ikke indeholde nogen af følgende: :values.',
    'doesnt_end_with' => 'Feltet :attribute må ikke slutte med nogen af følgende: :values.',
    'doesnt_start_with' => 'Feltet :attribute må ikke starte med nogen af følgende: :values.',
    'email' => 'Feltet :attribute skal være en gyldig e-mailadresse.',
    'encoding' => 'Feltet :attribute skal være kodet i :encoding.',
    'ends_with' => 'Feltet :attribute skal slutte med en af følgende: :values.',
    'enum' => 'Den valgte :attribute er ugyldig.',
    'exists' => 'Den valgte :attribute er ugyldig.',
    'extensions' => 'Feltet :attribute skal have en af følgende udvidelser: :values.',
    'file' => 'Feltet :attribute skal være en fil.',
    'filled' => 'Feltet :attribute skal have en værdi.',
    'gt' => [
        'array' => 'Feltet :attribute skal have mere end :value elementer.',
        'file' => 'Feltet :attribute skal være større end :value kilobytes.',
        'numeric' => 'Feltet :attribute skal være større end :value.',
        'string' => 'Feltet :attribute skal være større end :value tegn.',
    ],
    'gte' => [
        'array' => 'Feltet :attribute skal have :value elementer eller mere.',
        'file' => 'Feltet :attribute skal være større end eller lig med :value kilobytes.',
        'numeric' => 'Feltet :attribute skal være større end eller lig med :value.',
        'string' => 'Feltet :attribute skal være større end eller lig med :value tegn.',
    ],
    'hex_color' => 'Feltet :attribute skal være en gyldig hexadecimal farve.',
    'image' => 'Feltet :attribute skal være et billede.',
    'in' => 'Den valgte :attribute er ugyldig.',
    'in_array' => 'Feltet :attribute skal findes i :other.',
    'in_array_keys' => 'Feltet :attribute skal indeholde mindst én af følgende nøgler: :values.',
    'integer' => 'Feltet :attribute skal være et heltal.',
    'ip' => 'Feltet :attribute skal være en gyldig IP-adresse.',
    'ipv4' => 'Feltet :attribute skal være en gyldig IPv4-adresse.',
    'ipv6' => 'Feltet :attribute skal være en gyldig IPv6-adresse.',
    'json' => 'Feltet :attribute skal være en gyldig JSON-streng.',
    'list' => 'Feltet :attribute skal være en liste.',
    'lowercase' => 'Feltet :attribute skal være med små bogstaver.',
    'lt' => [
        'array' => 'Feltet :attribute skal have mindre end :value elementer.',
        'file' => 'Feltet :attribute skal være mindre end :value kilobytes.',
        'numeric' => 'Feltet :attribute skal være mindre end :value.',
        'string' => 'Feltet :attribute skal være mindre end :value tegn.',
    ],
    'lte' => [
        'array' => 'Feltet :attribute må ikke have mere end :value elementer.',
        'file' => 'Feltet :attribute skal være mindre end eller lig med :value kilobytes.',
        'numeric' => 'Feltet :attribute skal være mindre end eller lig med :value.',
        'string' => 'Feltet :attribute skal være mindre end eller lig med :value tegn.',
    ],
    'mac_address' => 'Feltet :attribute skal være en gyldig MAC-adresse.',
    'max' => [
        'array' => 'Feltet :attribute må ikke have mere end :max elementer.',
        'file' => 'Feltet :attribute må ikke være større end :max kilobytes.',
        'numeric' => 'Feltet :attribute må ikke være større end :max.',
        'string' => 'Feltet :attribute må ikke være større end :max tegn.',
    ],
    'max_digits' => 'Feltet :attribute må ikke have mere end :max cifre.',
    'mimes' => 'Feltet :attribute skal være en fil af typen: :values.',
    'mimetypes' => 'Feltet :attribute skal være en fil af typen: :values.',
    'min' => [
        'array' => 'Feltet :attribute skal have mindst :min elementer.',
        'file' => 'Feltet :attribute skal være mindst :min kilobytes.',
        'numeric' => 'Feltet :attribute skal være mindst :min.',
        'string' => 'Feltet :attribute skal have mindst :min tegn.',
    ],
    'min_digits' => 'Feltet :attribute skal have mindst :min cifre.',
    'missing' => 'Feltet :attribute skal mangle.',
    'missing_if' => 'Feltet :attribute skal mangle, når :other er :value.',
    'missing_unless' => 'Feltet :attribute skal mangle, medmindre :other er :value.',
    'missing_with' => 'Feltet :attribute skal mangle, når :values er til stede.',
    'missing_with_all' => 'Feltet :attribute skal mangle, når :values er til stede.',
    'multiple_of' => 'Feltet :attribute skal være et multiplum af :value.',
    'not_in' => 'Den valgte :attribute er ugyldig.',
    'not_regex' => 'Formatet på feltet :attribute er ugyldigt.',
    'numeric' => 'Feltet :attribute skal være et tal.',
    'password' => [
        'letters' => 'Feltet :attribute skal indeholde mindst ét bogstav.',
        'mixed' => 'Feltet :attribute skal indeholde mindst ét stort og ét lille bogstav.',
        'numbers' => 'Feltet :attribute skal indeholde mindst ét tal.',
        'symbols' => 'Feltet :attribute skal indeholde mindst ét symbol.',
        'uncompromised' => 'Den angivne :attribute er dukket op i en datalæk. Vælg venligst en anden :attribute.',
    ],
    'present' => 'Feltet :attribute skal være til stede.',
    'present_if' => 'Feltet :attribute skal være til stede, når :other er :value.',
    'present_unless' => 'Feltet :attribute skal være til stede, medmindre :other er :value.',
    'present_with' => 'Feltet :attribute skal være til stede, når :values er til stede.',
    'present_with_all' => 'Feltet :attribute skal være til stede, når :values er til stede.',
    'prohibited' => 'Feltet :attribute er forbudt.',
    'prohibited_if' => 'Feltet :attribute er forbudt, når :other er :value.',
    'prohibited_if_accepted' => 'Feltet :attribute er forbudt, når :other accepteres.',
    'prohibited_if_declined' => 'Feltet :attribute er forbudt, når :other afvises.',
    'prohibited_unless' => 'Feltet :attribute er forbudt, medmindre :other er i :values.',
    'prohibits' => 'Feltet :attribute forbyder :other at være til stede.',
    'regex' => 'Formatet på feltet :attribute er ugyldigt.',
    'required' => 'Feltet :attribute er påkrævet.',
    'required_array_keys' => 'Feltet :attribute skal indeholde poster for: :values.',
    'required_if' => 'Feltet :attribute er påkrævet, når :other er :value.',
    'required_if_accepted' => 'Feltet :attribute er påkrævet, når :other accepteres.',
    'required_if_declined' => 'Feltet :attribute er påkrævet, når :other afvises.',
    'required_unless' => 'Feltet :attribute er påkrævet, medmindre :other er i :values.',
    'required_with' => 'Feltet :attribute er påkrævet, når :values er til stede.',
    'required_with_all' => 'Feltet :attribute er påkrævet, når :values er til stede.',
    'required_without' => 'Feltet :attribute er påkrævet, når :values ikke er til stede.',
    'required_without_all' => 'Feltet :attribute er påkrævet, når ingen af :values er til stede.',
    'same' => 'Feltet :attribute skal matche :other.',
    'size' => [
        'array' => 'Feltet :attribute skal indeholde :size elementer.',
        'file' => 'Feltet :attribute skal være :size kilobytes.',
        'numeric' => 'Feltet :attribute skal være :size.',
        'string' => 'Feltet :attribute skal indeholde :size tegn.',
    ],
    'starts_with' => 'Feltet :attribute skal starte med en af følgende: :values.',
    'string' => 'Feltet :attribute skal være en tekst.',
    'timezone' => 'Feltet :attribute skal være en gyldig tidszone.',
    'unique' => ':attribute er allerede i brug.',
    'uploaded' => 'Det var ikke muligt at uploade :attribute.',
    'uppercase' => 'Feltet :attribute skal være med store bogstaver.',
    'url' => 'Feltet :attribute skal være en gyldig URL.',
    'ulid' => 'Feltet :attribute skal være en gyldig ULID.',
    'uuid' => 'Feltet :attribute skal være en gyldig UUID.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    */

    'attributes' => [],

];