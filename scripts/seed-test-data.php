<?php

/**
 * Seeds the pilot test examples from Pedagogiskt center (PC).
 * Local development only. Re-running replaces earlier seeded posts.
 *
 * wp eval-file wp-content/plugins/api-education-events-manager/scripts/seed-test-data.php --url=localhost:8080/pc/
 */

if (!defined('WP_CLI')) {
    exit;
}

const IEM_SEED_META = '_iem_seed';

$regLinkForms = 'https://forms.cloud.microsoft/pages/responsepage.aspx?id=J8ay-4hFL0y2pA37XcMTMBsJdEWP62BJjFlYk12BbqxUMlUyU0NUM1BTTFlJU1NHSEQ3RzFTWEQ4TS4u&route=shorturl';

$examples = [
    [
        'id'      => '1A:1',
        'title'   => 'Erfarenhetsträff för "Det syns inte" och "F-6 junior"',
        'content' => 'En gemensam inspirationsträff med erfarenhetsutbyte kring arbetet med Det syns inte och F-6 Junior. Ett tillfälle att knyta kontakter, fördjupa samtalet och dela idéer anpassade utifrån olika skolsammanhang – hela vägen från förskoleklass upp till gymnasiet.',
        'image'   => 'det_syns_inte',
        'terms'   => [
            'offering-type' => ['scheduled'],
            'organization'  => ['Pedagogiskt center'],
            'school-form'   => ['f-3', '4-6', '7-9', 'upper-secondary'],
            'participants'  => ['without-students'],
            'staff-role'    => ['teachers'],
            'subject'       => ['safety-health-study-environment'],
        ],
        'fields'  => [
            'attendancemode'       => 'offline',
            'locationType'         => 'venue',
            'locationName'         => 'Pedagogiskt center',
            'isFree'               => 1,
            'occasions'            => [['date' => '2026-11-10', 'startTime' => '15:00', 'endTime' => '16:30']],
            'registrationDeadline' => '2026-11-09',
            'registrationMethod'   => 'link',
            'registrationUrl'      => $regLinkForms,
        ],
    ],
    [
        'id'      => '1A:2',
        'title'   => 'Antisemitism och intolerans i skolan',
        'content' => 'En halvdag om hur antisemitism och konspirationsteorier kan ta sig uttryck i dag, om symboler och miljöer samt vilka didaktiska strategier som kan stödja personal i arbetet med svåra frågor i skolan.',
        'image'   => '10_feb',
        'terms'   => [
            'offering-type' => ['scheduled'],
            'organization'  => ['SFF', 'Levande Historia'],
            'school-form'   => ['4-6', '7-9', 'upper-secondary'],
            'participants'  => ['without-students'],
            'staff-role'    => ['teachers', 'student-health', 'school-leaders'],
            'subject'       => ['safety-health-study-environment'],
        ],
        'fields'  => [
            'audienceNote'         => 'Skolpersonal årskurs 6–9 och gymnasiet – lärare, elevhälsopersonal, skolledare och värdegrundsansvariga.',
            'attendancemode'       => 'offline',
            'locationType'         => 'venue',
            'locationName'         => 'Nicolaiskolans aula',
            'isFree'               => 1,
            'occasions'            => [
                ['date' => '2027-02-10', 'startTime' => '08:15', 'endTime' => '11:45', 'description' => 'Förmiddag'],
                ['date' => '2027-02-10', 'startTime' => '12:30', 'endTime' => '16:00', 'description' => 'Eftermiddag'],
            ],
            'registrationDeadline' => '2026-12-10',
            'registrationMethod'   => 'link',
            'registrationUrl'      => $regLinkForms,
        ],
    ],
    [
        'id'      => '1B',
        'title'   => 'Skolbio – Stargate',
        'content' => 'En julberättelse är en varm och realistisk film om syskon, ansvar och hopp i en utsatt vardag. En berörande skolbiofilm för mellanstadiet som öppnar för samtal om familj, klass, barns perspektiv och solidaritet.',
        'image'   => 'stargate',
        'terms'   => [
            'offering-type' => ['scheduled'],
            'organization'  => ['Skolbio Helsingborg'],
            'school-form'   => ['4-6'],
            'participants'  => ['with-students'],
            'subject'       => ['core-values'],
            'label'         => ['limited-seats'],
        ],
        'fields'  => [
            'video'                => 'https://www.youtube.com/watch?v=aOUNU3n_hHc',
            'attendancemode'       => 'offline',
            'locationType'         => 'venue',
            'locationName'         => 'Filmstaden',
            'locationAddress'      => ['address' => 'Mäster Palms plats 10, Helsingborg'],
            'isFree'               => 0,
            'pricesList'           => [['priceLabel' => 'Elev', 'price' => 20, 'unit' => 'per_student']],
            'priceInfo'            => 'Personal går gratis.',
            'occasions'            => [
                ['date' => '2026-12-01', 'startTime' => '09:45'],
                ['date' => '2026-12-02', 'startTime' => '09:45'],
            ],
            'registrationDeadline' => '2026-11-23',
            'registrationMethod'   => 'link',
            'registrationUrl'      => 'https://docs.google.com/forms/d/e/1FAIpQLSf2iCNl5v5wxraxyfzik6RHTpUAEqO_FIYVtSz988Zvwhq1Cw/viewform',
        ],
    ],
    [
        'id'      => '2C:1',
        'title'   => 'Utveckla matematikundervisningen i förskolan',
        'content' => 'En genomgång av och pedagogiska samtal kring den nya matematiköversikten som är ett stöd för pedagoger i vad varje område kan innebära i undervisningen. Den kan användas som ett planeringsstöd för utveckling av undervisning, kollegiala samtal och reflektion kring undervisningen. Vi anpassar träffen efter era behov.',
        'image'   => 'matematik_i_fsk',
        'terms'   => [
            'offering-type' => ['on-demand'],
            'organization'  => ['Pedagogiskt center'],
            'school-form'   => ['preschool'],
            'participants'  => ['without-students'],
            'staff-role'    => ['preschool-staff'],
            'subject'       => ['mathematics'],
        ],
        'fields'  => [
            'attendancemode'     => 'offline',
            'locationType'       => 'school',
            'isFree'             => 1,
            'availabilityText'   => 'Erbjuds enligt önskemål under läsåret. Tidsomfattning enligt överenskommelse.',
            'registrationMethod' => 'email',
            'registrationEmail'  => 'pedagogisktcenter@helsingborg.se',
            'registrationInfo'   => 'Rektor beställer via e-post.',
        ],
    ],
    [
        'id'      => '2C:2',
        'title'   => 'Se Sissela Nutleys föreläsning om digital stress',
        'content' => "Nu kan du som är anställd i Helsingborgs stad se den inspelade föreläsningen med hjärnforskaren Sissela Nutley.\n\nSissela Nutley presenterade de neurologiska förutsättningar som styr oss alla. Det handlar inte om att peka finger mot skärmar, utan om att förstå hur vi skapar en hållbar vardag för elever vars impulskontroll fortfarande är under utveckling.",
        'image'   => 'det_syns_inte',
        'terms'   => [
            'offering-type' => ['on-demand'],
            'organization'  => ['Pedagogiskt center'],
            'school-form'   => ['preschool', 'f-3', '4-6', '7-9', 'upper-secondary'],
            'participants'  => ['without-students'],
            'staff-role'    => ['all-staff'],
            'label'         => ['digital'],
        ],
        'fields'  => [
            'url'                 => 'https://hbglearns.helsingborg.se/learn/courses/2131/ny-forelasning-med-sissela-nutley-12-februari/lessons',
            'attendancemode'      => 'online',
            'locationName'        => 'Hbg learns',
            'onlineAttendenceUrl' => 'https://hbglearns.helsingborg.se/learn/courses/2131/ny-forelasning-med-sissela-nutley-12-februari/lessons',
            'isFree'              => 1,
            'availabilityText'    => 'Finns tillgänglig när som helst.',
            'availableUntil'      => '2027-06-15',
            'registrationMethod'  => 'none',
            'registrationInfo'    => 'Du hittar utbildningen när du vill i Hbg learns.',
        ],
    ],
    [
        'id'      => '2D',
        'title'   => 'Boka NTA-låda för grundskola',
        'content' => 'Boka ett NTA-tema och väck elevernas nyfikenhet för naturvetenskap och teknik från förskola till årskurs 9. Du får ett färdigt, läroplansanpassat material som förenar praktiskt undersökande med språkutveckling.',
        'image'   => 'bild_nta',
        'terms'   => [
            'offering-type' => ['on-demand'],
            'organization'  => ['Pedagogiskt center'],
            'school-form'   => ['f-3', '4-6', '7-9'],
            'participants'  => ['with-students'],
            'staff-role'    => ['teachers'],
            'subject'       => ['science', 'technology', 'mathematics'],
        ],
        'fields'  => [
            'url'                  => 'https://ntaskolutveckling.nu/arbeta-med-nta/#temasida',
            'attendancemode'       => 'offline',
            'locationType'         => 'school',
            'isFree'               => 0,
            'pricesList'           => [['priceLabel' => 'Temalåda', 'price' => 1200, 'unit' => 'per_term']],
            'priceInfo'            => 'En temalåda räcker till 30 elever/barn. I priset ingår material, utbildning och lärarhandledning.',
            'availabilityText'     => 'Bokas per termin.',
            'registrationDeadline' => '2026-12-15',
            'registrationMethod'   => 'link',
            'registrationUrl'      => 'https://intranat.helsingborg.se/sff/larande/pc-stem/nta/boka-temalada-och-temautbildning-1/',
        ],
    ],
];

/**
 * Creates a placeholder image attachment. The file is written straight to
 * the uploads storage, since wp_upload_dir() cannot create folders against
 * the local MinIO.
 */
function iem_placeholder_image(string $name): int
{
    $existing = get_posts(['post_type' => 'attachment', 'name' => 'iem-' . sanitize_title($name), 'numberposts' => 1, 'fields' => 'ids', 'post_status' => 'inherit']);
    if ($existing) {
        return (int) $existing[0];
    }

    $image = imagecreatetruecolor(1200, 675);
    imagefill($image, 0, 0, imagecolorallocate($image, 0xEC, 0xE7, 0xF5));
    imagestring($image, 5, 40, 320, 'Platshallare: ' . $name . '.jpg', imagecolorallocate($image, 0x4B, 0x2E, 0x83));
    ob_start();
    imagejpeg($image, null, 80);
    $bytes = ob_get_clean();

    $uploads  = wp_upload_dir(null, false);
    $relative = 'iem-seed/' . $name . '.jpg';
    if (file_put_contents($uploads['basedir'] . '/' . $relative, $bytes) === false) {
        WP_CLI::warning("Could not write placeholder image $relative");
        return 0;
    }

    $id = wp_insert_attachment([
        'post_title'     => $name,
        'post_name'      => 'iem-' . sanitize_title($name),
        'post_mime_type' => 'image/jpeg',
        'post_status'    => 'inherit',
        'guid'           => $uploads['baseurl'] . '/' . $relative,
    ], $relative);
    wp_update_attachment_metadata($id, ['width' => 1200, 'height' => 675, 'file' => $relative, 'sizes' => []]);

    return (int) $id;
}

/**
 * ACF stores date picker values as Ymd.
 */
function iem_acf_dates(mixed $value): mixed
{
    if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
        return str_replace('-', '', $value);
    }

    return is_array($value) ? array_map('iem_acf_dates', $value) : $value;
}

foreach (get_posts(['post_type' => 'offering', 'post_status' => 'any', 'numberposts' => -1, 'meta_key' => IEM_SEED_META, 'fields' => 'ids']) as $oldId) {
    wp_delete_post($oldId, true);
}

foreach ($examples as $example) {
    $postId = wp_insert_post([
        'post_type'    => 'offering',
        'post_status'  => 'publish',
        'post_title'   => $example['title'],
        'post_content' => $example['content'],
        'meta_input'   => [IEM_SEED_META => $example['id']],
    ], true);

    if (is_wp_error($postId)) {
        WP_CLI::error($postId->get_error_message());
    }

    foreach ($example['terms'] as $taxonomy => $terms) {
        $result = wp_set_object_terms($postId, $terms, $taxonomy);
        if (is_wp_error($result)) {
            WP_CLI::warning("{$example['id']} $taxonomy: " . $result->get_error_message());
        }
    }

    foreach ($example['fields'] as $name => $value) {
        update_field('field_iem_' . $name, iem_acf_dates($value), $postId);
    }

    $imageId = iem_placeholder_image($example['image']);
    if ($imageId) {
        update_field('field_iem_images', [$imageId], $postId);
    }

    WP_CLI::log("{$example['id']}: #$postId {$example['title']}");
}

WP_CLI::success(count($examples) . ' offerings seeded.');
