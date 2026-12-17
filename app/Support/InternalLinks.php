<?php

namespace App\Support;

/**
 * الروابط الداخلية: صفحات المدن + "الصفحة الرئيسية" لكل كلمة مفتاحية
 * حتى لا تتنافس صفحات الموقع على نفس الكلمة في جوجل.
 */
class InternalLinks
{
    /** صفحات المدن: slug => [الاسم، المنطقة] */
    public const CITIES = [
        'jubail'   => ['name' => 'الجبيل',  'region' => 'الجبيل الصناعية والمدنية'],
        'dammam'   => ['name' => 'الدمام',  'region' => 'الدمام والقطيف'],
        'khobar'   => ['name' => 'الخبر',   'region' => 'الخبر والظهران'],
        'hofuf'    => ['name' => 'الهفوف',  'region' => 'الأحساء'],
        'mubarraz' => ['name' => 'المبرز',  'region' => 'الأحساء'],
    ];

    /** خدمة => الكلمة المستخدمة في نص الرابط لصفحة المدينة */
    public const SERVICE_TOPIC = [
        'decoration' => 'ديكور',
        'finishing'  => 'تشطيب',
        'woodworks'  => 'أعمال خشبية وخزائن',
        'landscape'  => 'تنسيق حدائق',
    ];

    /**
     * مقالات تستهدف كلمة لها صفحة رئيسية أقوى.
     * slug => [رابط الصفحة الرئيسية، نص الرابط، جملة التعريف]
     */
    public const PILLARS = [
        // "ديكور الجبيل" → صفحة الجبيل هي الصفحة الأساسية
        'decoration-company-jubail' => ['/locations/jubail', 'ديكور الجبيل', 'للاطلاع على كل خدماتنا وأسئلة العملاء في المدينة، زر صفحة'],
        'interior-design-jubail'    => ['/locations/jubail', 'ديكور الجبيل', 'للاطلاع على كل خدماتنا وأسئلة العملاء في المدينة، زر صفحة'],
        'decor-shop-jubail'         => ['/locations/jubail', 'ديكور الجبيل', 'للاطلاع على كل خدماتنا وأسئلة العملاء في المدينة، زر صفحة'],
        'bedroom-decoration-jubail' => ['/locations/jubail', 'ديكور الجبيل', 'للاطلاع على كل خدماتنا وأسئلة العملاء في المدينة، زر صفحة'],
        'decoration-hofuf-ahsa'     => ['/locations/hofuf', 'ديكور الهفوف والأحساء', 'للاطلاع على كل خدماتنا في الأحساء، زر صفحة'],
        'decor-company-ahsa'        => ['/locations/hofuf', 'ديكور الهفوف والأحساء', 'للاطلاع على كل خدماتنا في الأحساء، زر صفحة'],
        'interior-design-ahsa'      => ['/locations/hofuf', 'ديكور الهفوف والأحساء', 'للاطلاع على كل خدماتنا في الأحساء، زر صفحة'],

        // "جبس بورد" → الدليل الشامل هو الصفحة الأساسية
        'gypsum-jubail'      => ['/articles/gypsum-board-guide', 'دليل الجبس بورد الشامل', 'لمعرفة أنواع الجبس بورد ومميزاته وعيوبه بالتفصيل، اقرأ'],
        'gypsum-board-hofuf' => ['/articles/gypsum-board-guide', 'دليل الجبس بورد الشامل', 'لمعرفة أنواع الجبس بورد ومميزاته وعيوبه بالتفصيل، اقرأ'],
        'gypsum-board-dammam' => ['/articles/gypsum-board-guide', 'دليل الجبس بورد الشامل', 'لمعرفة أنواع الجبس بورد ومميزاته وعيوبه بالتفصيل، اقرأ'],

        // "خزائن" → دليل الخزائن المدمجة هو الصفحة الأساسية
        'wardrobes-jubail' => ['/articles/built-in-wardrobes-guide', 'دليل خزائن الملابس المدمجة', 'لمقارنة الخامات والتصاميم والأسعار، اقرأ'],
        'wardrobes-ahsa'   => ['/articles/built-in-wardrobes-guide', 'دليل خزائن الملابس المدمجة', 'لمقارنة الخامات والتصاميم والأسعار، اقرأ'],
    ];

    /** المقالات المحلية التي يجب أن يربط إليها كل دليل شامل */
    public const PILLAR_CHILDREN = [
        'gypsum-board-guide'       => ['gypsum-jubail', 'gypsum-board-dammam', 'gypsum-board-hofuf'],
        'built-in-wardrobes-guide' => ['wardrobes-jubail', 'wardrobes-ahsa', 'wardrobe-materials'],
    ];

    /** المدينة التي يخص المقال (من الـ slug) */
    public static function cityFor(string $slug): ?string
    {
        return match (true) {
            str_contains($slug, 'jubail')   => 'jubail',
            str_contains($slug, 'mubarraz') => 'mubarraz',
            str_contains($slug, 'hofuf'), str_contains($slug, 'ahsa') => 'hofuf',
            str_contains($slug, 'khobar') => 'khobar',
            str_contains($slug, 'dammam') => 'dammam',
            default => null,
        };
    }

    public static function pillar(string $slug): ?array
    {
        $p = self::PILLARS[$slug] ?? null;

        return $p ? ['url' => $p[0], 'anchor' => $p[1], 'lead' => $p[2]] : null;
    }

    public static function children(string $slug): array
    {
        return array_values(array_filter(array_map(
            fn ($s) => Articles::find($s),
            self::PILLAR_CHILDREN[$slug] ?? []
        )));
    }
}
