<?php
/**
 * @see https://github.com/artesaos/seotools
 */

return [
    'meta' => [
        /*
         * The default configurations to be used by the meta generator.
         */
        'defaults'       => [
            'title'        => "SMK Negeri 5 Telkom Banda Aceh", // set false to total remove
            'titleBefore'  => false, // Put defaults.title before page title, like 'It's Over 9000! - Dashboard'
            'description'  => 'Sekolah kami berkonsentrasi pada bidang Teknologi Informasi dan Komunikasi', // set false to total remove
            'separator'    => ' - ',
            'keywords'     => ['smk', 'smk 5', 'smkn 5', 'smkn 5 telkom', 'smkn 5 telkom banda aceh', 'teknik jaringan akses', 'rekayasa perangkat lunak', 'multimedia', 'teknik komputer dan jaringan', 'tja', 'rpl', 'mm', 'tkj', 'tik', 'teknologi informasi dan komunikasi', 'dinas pendidikan', 'dinas pendidikan pemuda dan olahraga', 'disdikpora', 'pemerintah aceh', 'banda aceh', 'aceh'],
            'canonical'    => false, // Set to null or 'full' to use Url::full(), set to 'current' to use Url::current(), set false to total remove
            'robots'       => false, // Set to 'all', 'none' or any combination of index/noindex and follow/nofollow
        ],
        /*
         * Webmaster tags are always added.
         */
        'webmaster_tags' => [
            'google'    => null,
            'bing'      => null,
            'alexa'     => null,
            'pinterest' => null,
            'yandex'    => null,
            'norton'    => null,
        ],

        'add_notranslate_class' => false,
    ],
    'opengraph' => [
        /*
         * The default configurations to be used by the opengraph generator.
         */
        'defaults' => [
            'title'       => 'SMK Negeri 5 Telkom Banda Aceh', // set false to total remove
            'description' => 'Sekolah kami berkonsentrasi pada bidang Teknologi Informasi dan Komunikasi', // set false to total remove
            'url'         => false, // Set null for using Url::current(), set false to total remove
            'type'        => false,
            'site_name'   => false,
            'images'      => [],
        ],
    ],
    'twitter' => [
        /*
         * The default values to be used by the twitter cards generator.
         */
        'defaults' => [
            //'card'        => 'summary',
            //'site'        => '@LuizVinicius73',
        ],
    ],
    'json-ld' => [
        /*
         * The default configurations to be used by the json-ld generator.
         */
        'defaults' => [
            'title'       => 'SMK Negeri 5 Telkom Banda Aceh', // set false to total remove
            'description' => 'Sekolah kami berkonsentrasi pada bidang Teknologi Informasi dan Komunikasi', // set false to total remove
            'url'         => false, // Set to null or 'full' to use Url::full(), set to 'current' to use Url::current(), set false to total remove
            'type'        => 'WebPage',
            'images'      => [],
        ],
    ],
];
