getOrgChart.themes.myTheme = {
    size: [400, 180],
    toolbarHeight: 46,
    textPoints: [{
            x: 20,
            y: 45,
            width: 370
        },
        {
            x: 120,
            y: 100,
            width: 200
        },
        {
            x: 120,
            y: 125,
            width: 200
        }
    ],
    //textPointsNoImage: [] NOT IMPLEMENTED,
    box: '<rect x="0" y="0" height="180" width="400" rx="10" ry="10" class="get-box"></rect>',
    text: '<text width="[width]" class="get-text get-text-[index]" x="[x]" y="[y]">[text]</text>',
    image: '<clipPath id="clip"><circle cx="60" cy="120" r="40" /></clipPath><image preserveAspectRatio="xMidYMid slice" clip-path="url(#clip)" xlink:href="[href]" x="20" y="80" height="80" width="80"/>',
    expandCollapseBtnRadius: 20
};

getOrgChart.themes.myCustomTheme = {
    size: [400, 0],
    toolbarHeight: 46,
    textPoints: [{
            x: 20,
            y: 45,
            width: 370
        },
        {
            x: 120,
            y: 100,
            width: 200
        },
        {
            x: 120,
            y: 125,
            width: 200
        }
    ],
    //textPointsNoImage: [] NOT IMPLEMENTED,
    box: '<rect x="0" y="0" height="0" width="400" rx="10" ry="10" class="get-box"></rect>',
    text: '',
    image: '',
    expandCollapseBtnRadius: 20
};

var peopleElement = document.getElementById("people");

var orgChart = new getOrgChart(peopleElement, {
    color: 'neutralgrey',
    theme: 'myTheme',
    primaryFields: ["title", "name", "nip", "mail"],
    photoFields: ["image"],
    secondParentIdField: "secondParenId",
    enableEdit: false,
    enableDetailsView: false,
    expandToLevel: null,
    orientation: getOrgChart.RO_TOP_PARENT_LEFT,
    dataSource: [
        {
        id: 1,
        parentId: null,
        secondParenId: null,
        title: "Kepala Sekolah",
        name: "Muhammad Husin",
        nip: "NIP. 196606251991031006",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 2,
        parentId: null,
        secondParenId: 1,
        title: "Komite Sekolah",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 3,
        parentId: 1,
        secondParenId: null,
        title: "Level-0",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 4,
        parentId: 3,
        secondParenId: null,
        title: "Level-1",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 5,
        parentId: 3,
        secondParenId: null,
        title: "Kepala Tata Usaha",
        name: "Marzuki",
        nip: "NIP. 196409161986011001",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 6,
        parentId: 5,
        secondParenId: null,
        title: "Bendahara Sekolah",
        name: "Nelly Agustina",
        nip: "NIP. 197408121994122001",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 7,
        parentId: 5,
        secondParenId: null,
        title: "Bendahara Komite",
        name: "Tihajar",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 8,
        parentId: 5,
        secondParenId: null,
        title: "Inventaris Barang",
        name: "Sofyan",
        nip: "NIP. 196912312007011056",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 9,
        parentId: 5,
        secondParenId: null,
        title: "Tenaga Administrasi",
        name: "Salawiyah",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 10,
        parentId: 5,
        secondParenId: null,
        title: "Operator DAPODIK",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 11,
        parentId: 5,
        secondParenId: null,
        title: "Staf Kebersihan",
        name: "Supardi",
        nip: "NIP. 196509251990031002",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 12,
        parentId: 5,
        secondParenId: null,
        title: "Keamanan Sekolah",
        name: "Jafaruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 13,
        parentId: 5,
        secondParenId: null,
        title: "Keamanan Sekolah",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 14,
        parentId: 4,
        secondParenId: null,
        title: "Level-2",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 15,
        parentId: 14,
        secondParenId: null,
        title: "Level-3",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 16,
        parentId: 14,
        secondParenId: null,
        title: "WAKA. Kurikulum",
        name: "Marwan",
        nip: "NIP. 196502152005041001",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 17,
        parentId: 14,
        secondParenId: null,
        title: "WAKA. Kesiswaan",
        name: "Syafrida Nur",
        nip: "NIP. 197409092007012004",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 18,
        parentId: 14,
        secondParenId: null,
        title: "WAKA. Sarana & Prasarana",
        name: "Nuriaman",
        nip: "NIP. 196609221992032014",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 19,
        parentId: 14,
        secondParenId: null,
        title: "WAKA. HUMAS",
        name: "Zulkarnaini",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 20,
        parentId: 16,
        secondParenId: null,
        title: "Staf Pengajaran",
        name: "Iskandar",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 21,
        parentId: 16,
        secondParenId: null,
        title: "Staf Administrasi",
        name: "Martini",
        nip: "NIP. 198112022006042008",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 22,
        parentId: 17,
        secondParenId: null,
        title: "Pembina OSIS",
        name: "Nurul Hayati",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 23,
        parentId: 17,
        secondParenId: null,
        title: "Pembina Pramuka",
        name: "Cut Asisah",
        nip: "NIP. 196407101984122001",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 24,
        parentId: 18,
        secondParenId: null,
        title: "Staf Inventaris",
        name: "Maria Ulfa",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 25,
        parentId: 18,
        secondParenId: null,
        title: "Staf Lingkungan Hidup",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 26,
        parentId: 19,
        secondParenId: null,
        title: "Koor. BKK",
        name: "Wahyudi Hasbi, S. T",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 27,
        parentId: 19,
        secondParenId: null,
        title: "Koor. PRAKERIN",
        name: "Nurdin Saputra",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 28,
        parentId: 15,
        secondParenId: null,
        title: "Level-4",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 29,
        parentId: 28,
        secondParenId: null,
        title: "Level-5",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 30,
        parentId: 28,
        secondParenId: null,
        title: "Ka. Jur. TJA",
        name: "Rahmita",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 31,
        parentId: 30,
        secondParenId: null,
        title: "Ka. Lab. Fiber Optic",
        name: "Wahyudi Hasbi, S. T",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 32,
        parentId: 30,
        secondParenId: null,
        title: "Ka. Lab. JARLOKAT",
        name: "Zulkarnaini",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 33,
        parentId: 30,
        secondParenId: null,
        title: "Ka. Lab. Radio",
        name: "Wahyudi Hasbi, S. T",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 34,
        parentId: 28,
        secondParenId: null,
        title: "Ka. Jur. RPL",
        name: "Khairullah",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 35,
        parentId: 34,
        secondParenId: null,
        title: "Ka. Lab. Pemrog. WEB",
        name: "Asrul",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 36,
        parentId: 34,
        secondParenId: null,
        title: "Ka. Lab. JARKOM",
        name: "Bonanza Pernandos",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 37,
        parentId: 28,
        secondParenId: null,
        title: "Ka. Jur. MM",
        name: "Khairullah",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 38,
        parentId: 37,
        secondParenId: null,
        title: "Ka. Lab. Design Grafis",
        name: "Nurdin Saputra",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 39,
        parentId: 29,
        secondParenId: null,
        title: "Level-6",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 40,
        parentId: 39,
        secondParenId: null,
        title: "Level-7",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 41,
        parentId: 39,
        secondParenId: null,
        title: "Koor. BK",
        name: "Evi Susilawati",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 42,
        parentId: 39,
        secondParenId: null,
        title: "Koor. Normatif Adaftif",
        name: "Fitraini",
        nip: "NIP. 197410152008012001",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 43,
        parentId: 39,
        secondParenId: null,
        title: "Ka. Perpustakaan",
        name: "Sahriati",
        nip: "NIP. 197007042006042006",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 44,
        parentId: 43,
        secondParenId: null,
        title: "Pustakawan",
        name: "Rizki Amanda",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 45,
        parentId: 40,
        secondParenId: null,
        title: "Level-8",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 46,
        parentId: 45,
        secondParenId: null,
        title: "Level-9",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 47,
        parentId: 45,
        secondParenId: null,
        title: "Walikelas",
        name: "",
        nip: "",
        image: "/images/front/site/users/blank_users.jpg"
        },
        {
        id: 48,
        parentId: 45,
        secondParenId: null,
        title: "Guru",
        name: "",
        nip: "",
        image: "/images/front/site/users/blank_users.jpg"
        },
        {
        id: 49,
        parentId: 46,
        secondParenId: null,
        title: "Level-10",
        name: "Amiruddin",
        nip: "NIP. -",
        image: "/images/front/site/users/small_200_blank_user.png"
        },
        {
        id: 50,
        parentId: 46,
        secondParenId: null,
        title: "Siswa",
        name: "",
        nip: "",
        image: "/images/front/site/users/blank_users.jpg"
        }
        ],
    customize: {
        "3": {
            theme: "myCustomTheme"
        },
        "4": {
            theme: "myCustomTheme"
        },
        "14": {
            theme: "myCustomTheme"
        },
        "15": {
            theme: "myCustomTheme"
        },
        "28": {
            theme: "myCustomTheme"
        },
        "29": {
            theme: "myCustomTheme"
        },
        "39": {
            theme: "myCustomTheme"
        },
        "40": {
            theme: "myCustomTheme"
        },
        "45": {
            theme: "myCustomTheme"
        },
        "46": {
            theme: "myCustomTheme"
        },
        "49": {
            theme: "myCustomTheme"
        },
    }
});

document.querySelector('path[data-link-id="46"]').remove();