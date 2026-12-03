export interface OrgOfficerItem {
    id?: string;
    role: string;
    name: string;
    period: string;
    bio: string;
    photo: string;
    is_highlight?: boolean;
    detail_bio?: string;
    duties?: string;
    origin?: string;
    contact?: string;
}

export interface OrgArticleItem {
    role: string;
    note: string;
    holder: string;
    photo?: string;
    authority?: string;
    term?: string;
    members?: OrgOfficerItem[];
}

export interface OrgProvisionItem {
    title?: string;
    text: string;
    basis?: string;
    detail?: string;
}

export const DEFAULT_ORG_BADGE = 'AD Pasal 9 · Tata Kepengurusan Paguyuban';
export const DEFAULT_ORG_TITLE = 'Struktur Kepengurusan KWS';
export const DEFAULT_ORG_DESC =
    'Susunan kepengurusan resmi Paguyuban Kumpulan Wargi Sukapura (KWS) untuk tingkat Puser, cabang Pusat, serta struktur lengkap tingkat Pusat dan Korwil sesuai AD/ART Pasal 9.';

export const DEFAULT_ORG_PUSER_TITLE = 'Kepengurusan Puser';
export const DEFAULT_ORG_PUSER_SUBTITLE =
    'Tiga pimpinan utama di tingkat Puser.';

export const DEFAULT_ORG_PUSER: OrgOfficerItem[] = [
    {
        id: 'wakil-ketua-umum-puser',
        role: 'Wakil Ketua Umum Puser',
        name: '[Nama Wakil Ketua Umum Puser]',
        period: '[Tahun Jabatan]',
        bio: '[Bio singkat pengurus akan ditampilkan di sini.]',
        photo: '',
        is_highlight: false,
        detail_bio:
            '[Profil lengkap, kiprah pengabdian di Paguyuban KWS, dan latar belakang Wakil Ketua Umum Puser akan ditampilkan di sini.]',
        duties: 'Membantu Ketua Umum Puser mengoordinasikan kebijakan strategis lintas cabang Pusat serta mewakili Ketua Umum Puser apabila berhalangan.',
        origin: '[Wilayah / Garis Trah Sukapura]',
        contact: '[Email / Sekretariat Puser]',
    },
    {
        id: 'ketua-umum-puser',
        role: 'Ketua Umum Puser',
        name: '[Nama Ketua Umum Puser]',
        period: '[Tahun Jabatan]',
        bio: '[Bio singkat pimpinan utama Puser akan ditampilkan di sini.]',
        photo: '',
        is_highlight: true,
        detail_bio:
            '[Profil lengkap, rekam jejak kepemimpinan, dan amanah pengabdian Ketua Umum Puser Paguyuban KWS akan ditampilkan di sini.]',
        duties: 'Memegang kepemimpinan tertinggi di tingkat Puser, menjaga marwah AD/ART Paguyuban KWS, serta mengarahkan konsolidasi kepengurusan Pusat dan Korwil.',
        origin: '[Wilayah / Garis Trah Sukapura]',
        contact: '[Email / Sekretariat Puser]',
    },
    {
        id: 'sekretaris-utama-puser',
        role: 'Sekretaris Utama Puser',
        name: '[Nama Sekretaris Utama Puser]',
        period: '[Tahun Jabatan]',
        bio: '[Bio singkat pengurus akan ditampilkan di sini.]',
        photo: '',
        is_highlight: false,
        detail_bio:
            '[Profil lengkap dan riwayat pengabdian Sekretaris Utama Puser dalam tata kelola administrasi serta arsip paguyuban akan ditampilkan di sini.]',
        duties: 'Mengelola kesekretariatan induk tingkat Puser, pengarsipan ketetapan resmi paguyuban, korespondensi, serta dokumentasi musyawarah.',
        origin: '[Wilayah / Garis Trah Sukapura]',
        contact: '[Email / Sekretariat Puser]',
    },
];

export const DEFAULT_ORG_PUSAT_TITLE = 'Kepengurusan Pusat';
export const DEFAULT_ORG_PUSAT_SUBTITLE =
    'Cabang kepengurusan Pusat terpisah di bawah tingkat Puser.';

export const DEFAULT_ORG_PUSAT: OrgOfficerItem[] = [
    {
        id: 'wakil-ketua-umum-pusat',
        role: 'Wakil Ketua Umum Pusat',
        name: '[Nama Wakil Ketua Umum Pusat]',
        period: '[Tahun Jabatan]',
        bio: '[Bio singkat pengurus akan ditampilkan di sini.]',
        photo: '',
        is_highlight: false,
        detail_bio:
            '[Profil lengkap dan peran strategis Wakil Ketua Umum Pusat dalam mendukung program kerja kepengurusan Pusat akan ditampilkan di sini.]',
        duties: 'Mendampingi Ketua Umum Pusat mengoordinasikan bidang-bidang kerja harian tingkat Pusat dan pembinaan Koordinator Wilayah.',
        origin: '[Wilayah / Garis Trah Sukapura]',
        contact: '[Email / Sekretariat Pusat]',
    },
    {
        id: 'ketua-umum-pusat',
        role: 'Ketua Umum Pusat',
        name: '[Nama Ketua Umum Pusat]',
        period: '[Tahun Jabatan]',
        bio: '[Bio singkat ketua cabang Pusat akan ditampilkan di sini.]',
        photo: '',
        is_highlight: true,
        detail_bio:
            '[Profil lengkap, kiprah pengabdian, dan visi kepengurusan Ketua Umum Pusat Paguyuban KWS akan ditampilkan di sini.]',
        duties: 'Memimpin kepengurusan KWS tingkat Pusat (tidak merangkap jabatan sesuai AD Pasal 9), melaksanakan program kerja pusat, serta mengoordinasikan hubungan antar Korwil.',
        origin: '[Wilayah / Garis Trah Sukapura]',
        contact: '[Email / Sekretariat Pusat]',
    },
    {
        id: 'sekretaris-pusat',
        role: 'Sekretaris Pusat',
        name: '[Nama Sekretaris Pusat]',
        period: '[Tahun Jabatan]',
        bio: '[Bio singkat pengurus akan ditampilkan di sini.]',
        photo: '',
        is_highlight: false,
        detail_bio:
            '[Profil lengkap dan riwayat pengabdian Sekretaris Pusat dalam penyelenggaraan administrasi cabang Pusat akan ditampilkan di sini.]',
        duties: 'Melaksanakan administrasi harian tingkat Pusat, penjadwalan rapat pengurus harian, serta koordinasi tata usaha bersama Sekretaris I dan II.',
        origin: '[Wilayah / Garis Trah Sukapura]',
        contact: '[Email / Sekretariat Pusat]',
    },
];

export const DEFAULT_ORG_PUSAT_LIST_TITLE = 'Di Tingkat Pusat';
export const DEFAULT_ORG_PUSAT_ITEMS: OrgArticleItem[] = [
    {
        role: 'Dewan Sesepuh',
        note: 'Terdiri dari sebanyak-banyaknya 5 (lima) orang',
        holder: '[Daftar nama Dewan Sesepuh Pusat]',
        authority:
            'Memberikan pertimbangan moral, menjaga keluhuran adat Kasukapuraan, serta menasihati Pengurus Harian K.W.S tingkat Pusat dalam keputusan strategis.',
        term: 'Maksimal 5 (lima) tokoh sesepuh sesuai ketetapan AD Pasal 9.',
        members: [],
    },
    {
        role: 'Ketua Umum',
        note: 'Pimpinan tertinggi tingkat Pusat (tidak merangkap jabatan)',
        holder: '[Nama Ketua Umum Pusat]',
        authority:
            'Memimpin seluruh jalannya organisasi tingkat Pusat, menetapkan program kerja hasil musyawarah, serta mewakili K.W.S Pusat ke dalam maupun ke luar organisasi.',
        term: 'Tidak dibenarkan memegang jabatan rangkap dalam kepengurusan.',
        members: [],
    },
    {
        role: 'Ketua I, II, dan III',
        note: 'Unsur pimpinan harian bidang tingkat Pusat',
        holder: '[Nama Ketua I, II, dan III]',
        authority:
            'Membantu Ketua Umum Pusat dalam mengoordinasikan bidang-bidang strategis, membina Korwil, dan melaksanakan amanah harian organisasi.',
        term: 'Masa bakti mengikuti periode kepengurusan K.W.S Pusat.',
        members: [],
    },
    {
        role: 'Sekretaris Umum',
        note: 'Koordinator utama kesekretariatan Pusat',
        holder: '[Nama Sekretaris Umum]',
        authority:
            'Mengendalikan administrasi organisasi, surat-menyurat resmi, dokumentasi rapat kerja, serta tata kelola arsip silsilah dan keanggotaan Pusat.',
        term: 'Masa bakti mengikuti periode kepengurusan K.W.S Pusat.',
        members: [],
    },
    {
        role: 'Sekretaris I dan II',
        note: 'Pelaksana administrasi dan kesekretariatan Pusat',
        holder: '[Nama Sekretaris I dan II]',
        authority:
            'Membantu Sekretaris Umum dalam pencatatan notulensi, pengarsipan surat keluar-masuk, serta pelayanan kesekretariatan wargi.',
        term: 'Masa bakti mengikuti periode kepengurusan K.W.S Pusat.',
        members: [],
    },
    {
        role: 'Bendahara Umum',
        note: 'Penanggung jawab utama perbendaharaan Pusat',
        holder: '[Nama Bendahara Umum]',
        authority:
            'Mengelola anggaran pendapatan dan belanja paguyuban tingkat Pusat, menertibkan pembukuan, dan menyampaikan laporan keuangan berkala.',
        term: 'Masa bakti mengikuti periode kepengurusan K.W.S Pusat.',
        members: [],
    },
    {
        role: 'Bendahara I dan II',
        note: 'Pelaksana tata kelola keuangan Pusat',
        holder: '[Nama Bendahara I dan II]',
        authority:
            'Membantu Bendahara Umum dalam pencatatan transaksi kas, pengelolaan iuran atau donasi wargi, serta verifikasi pertanggungjawaban anggaran.',
        term: 'Masa bakti mengikuti periode kepengurusan K.W.S Pusat.',
        members: [],
    },
    {
        role: 'Bidang-Bidang yang Diperlukan',
        note: 'Kelengkapan bidang kerja sesuai kebutuhan organisasi',
        holder: '[Daftar bidang dan koordinator]',
        authority:
            'Menyelenggarakan program tematik organisasi seperti pelestarian budaya Sunda/Kasukapuraan, verifikasi silsilah, sosial kemasyarakatan, pendidikan, dan publikasi.',
        term: 'Dibentuk dan disesuaikan menurut kebutuhan program kerja Pusat.',
        members: [],
    },
];

export const DEFAULT_ORG_KORWIL_LIST_TITLE = 'Di Tingkat Korwil';
export const DEFAULT_ORG_KORWIL_ITEMS: OrgArticleItem[] = [
    {
        role: 'Dewan Sesepuh',
        note: 'Terdiri dari sebanyak-banyaknya 5 (lima) orang',
        holder: '[Daftar nama Dewan Sesepuh Korwil]',
        authority:
            'Memberikan arahan, nasihat sesepuh, serta pengayoman adat bagi warga keturunan Sukapura di lingkup Koordinator Wilayah.',
        term: 'Maksimal 5 (lima) orang sesepuh di tingkat Korwil.',
        members: [],
    },
    {
        role: 'Ketua, Wakil Ketua',
        note: 'Pimpinan koordinator wilayah (Korwil)',
        holder: '[Nama Ketua & Wakil Ketua Korwil]',
        authority:
            'Memimpin konsolidasi wargi Sukapura di wilayah kerja masing-masing dan menjembatani program Pengurus Pusat dengan warga daerah.',
        term: 'Masa bakti mengikuti periode kepengurusan wilayah Korwil.',
        members: [],
    },
    {
        role: 'Sekretaris, Wakil Sekretaris',
        note: 'Pelaksana administrasi dan kesekretariatan Korwil',
        holder: '[Nama Sekretaris & Wakil Sekretaris]',
        authority:
            'Menghimpun pendataan keluarga wargi tingkat wilayah, mencatat hasil musyawarah Korwil, serta berkoordinasi administratif dengan Sekretaris Pusat.',
        term: 'Masa bakti mengikuti periode kepengurusan wilayah Korwil.',
        members: [],
    },
    {
        role: 'Bendahara, Wakil Bendahara',
        note: 'Pengelola perbendaharaan tingkat Korwil',
        holder: '[Nama Bendahara & Wakil Bendahara]',
        authority:
            'Mengelola dana operasional kegiatan wilayah, menyalurkan bantuan sosial antarwargi, serta menyusun laporan kas Korwil secara transparan.',
        term: 'Masa bakti mengikuti periode kepengurusan wilayah Korwil.',
        members: [],
    },
    {
        role: 'Biro-Biro Bila Dianggap Perlu',
        note: 'Unit pelaksana teknis sesuai kebutuhan wilayah',
        holder: '[Daftar biro Korwil]',
        authority:
            'Melaksanakan kegiatan teknis kewilayahan seperti biro silaturahmi, pendataan dzuriah daerah, kesenian tradisional, maupun bakti sosial.',
        term: 'Dibentuk berdasarkan kebutuhan nyata masing-masing Korwil.',
        members: [],
    },
];

export const DEFAULT_ORG_PROVISIONS_TITLE = 'Pengisian Jabatan Antar Waktu';
export const DEFAULT_ORG_PROVISIONS: OrgProvisionItem[] = [
    {
        title: 'Kewenangan Mengisi Lowongan Pengurus',
        text: 'Jika terjadi lowongan dalam susunan pengurus, maka Pengurus Harian K.W.S Pusat mempunyai wewenang untuk memilih/menetapkan/mengisi lowongan tersebut.',
        basis: 'Ketentuan AD Pasal 9 · Butir 1',
        detail: 'Lowongan jabatan akibat berhalangan tetap, mengundurkan diri, atau penyesuaian formasi dapat diisi langsung melalui ketetapan rapat Pengurus Harian K.W.S Pusat agar roda organisasi tetap berjalan tanpa kekosongan fungsi.',
    },
    {
        title: 'Larangan Rangkap Jabatan Ketua Umum',
        text: 'Ketua Umum tidak dibenarkan memegang jabatan rangkap dalam kepengurusan.',
        basis: 'Ketentuan AD Pasal 9 · Butir 2',
        detail: 'Aturan ini menjamin independensi, fokus kepemimpinan, serta pemisahan tanggung jawab antara Ketua Umum dan unit pelaksana lainnya dalam struktur Paguyuban K.W.S.',
    },
    {
        title: 'Mekanisme Pengisian Kekosongan Ketua Umum',
        text: 'Pengisian kekosongan jabatan Ketua Umum dilakukan melalui Musyawarah Kerja Pusat K.W.S.',
        basis: 'Ketentuan AD Pasal 9 · Butir 3',
        detail: 'Apabila jabatan Ketua Umum mengalami kekosongan antar waktu, penetapan pengganti resmi wajib dimusyawarahkan dan diputuskan dalam forum Musyawarah Kerja Pusat K.W.S.',
    },
];

export function normalizeOrgOfficer(
    raw: Partial<OrgOfficerItem> | null | undefined,
    fallbackIdx = 0,
): OrgOfficerItem {
    return {
        id: raw?.id || `officer-${fallbackIdx + 1}`,
        role: raw?.role ?? '',
        name: raw?.name ?? '',
        period: raw?.period ?? '',
        bio: raw?.bio ?? '',
        photo: raw?.photo ?? '',
        is_highlight: Boolean(raw?.is_highlight),
        detail_bio: raw?.detail_bio ?? '',
        duties: raw?.duties ?? '',
        origin: raw?.origin ?? '',
        contact: raw?.contact ?? '',
    };
}

export function normalizeOrgArticle(
    raw: Partial<OrgArticleItem> | null | undefined,
): OrgArticleItem {
    const rawMembers = Array.isArray(raw?.members) ? raw.members : [];
    return {
        role: raw?.role ?? '',
        note: raw?.note ?? '',
        holder: raw?.holder ?? '',
        photo: raw?.photo ?? '',
        authority: raw?.authority ?? '',
        term: raw?.term ?? '',
        members: rawMembers.map((member, idx) =>
            normalizeOrgOfficer(member, idx),
        ),
    };
}

export function getOrgArticlePhoto(item: OrgArticleItem): string {
    if (item.photo) {
        return item.photo;
    }
    const memberWithPhoto = item.members?.find((m) => Boolean(m.photo));
    return memberWithPhoto?.photo || '';
}

export function normalizeOrgProvision(
    raw: Partial<OrgProvisionItem> | null | undefined,
    fallbackIdx = 0,
): OrgProvisionItem {
    return {
        title: raw?.title || `Ketentuan ${fallbackIdx + 1}`,
        text: raw?.text ?? '',
        basis: raw?.basis || `Ketentuan AD Pasal 9 · Butir ${fallbackIdx + 1}`,
        detail: raw?.detail ?? '',
    };
}

/**
 * Safely parse dynamic CMS JSON/array settings with a deep-cloned fallback list.
 */
export function parseAboutOrgJson<T>(raw: unknown, fallback: T[]): T[] {
    let parsed = raw;
    if (typeof parsed === 'string') {
        try {
            parsed = JSON.parse(parsed);
        } catch {
            parsed = null;
        }
    }
    if (Array.isArray(parsed) && parsed.length > 0) {
        return JSON.parse(JSON.stringify(parsed)) as T[];
    }
    return JSON.parse(JSON.stringify(fallback)) as T[];
}

export function parseOrgOfficersJson(
    raw: unknown,
    fallback: OrgOfficerItem[],
): OrgOfficerItem[] {
    const parsed = parseAboutOrgJson<Partial<OrgOfficerItem>>(raw, fallback);
    return parsed.map((item, idx) => {
        const fb = fallback[idx];
        const normalized = normalizeOrgOfficer(item, idx);
        if (fb) {
            if (!normalized.detail_bio && item.detail_bio === undefined) {
                normalized.detail_bio = fb.detail_bio ?? '';
            }
            if (!normalized.duties && item.duties === undefined) {
                normalized.duties = fb.duties ?? '';
            }
            if (!normalized.origin && item.origin === undefined) {
                normalized.origin = fb.origin ?? '';
            }
            if (!normalized.contact && item.contact === undefined) {
                normalized.contact = fb.contact ?? '';
            }
        }
        return normalized;
    });
}

export function parseOrgArticlesJson(
    raw: unknown,
    fallback: OrgArticleItem[],
): OrgArticleItem[] {
    const parsed = parseAboutOrgJson<Partial<OrgArticleItem>>(raw, fallback);
    return parsed.map((item, idx) => {
        const fb = fallback.find((f) => f.role === item.role) || fallback[idx];
        const normalized = normalizeOrgArticle(item);
        if (fb) {
            if (!normalized.authority && item.authority === undefined) {
                normalized.authority = fb.authority ?? '';
            }
            if (!normalized.term && item.term === undefined) {
                normalized.term = fb.term ?? '';
            }
        }
        return normalized;
    });
}

export function parseOrgProvisionsJson(
    raw: unknown,
    fallback: OrgProvisionItem[],
): OrgProvisionItem[] {
    const parsed = parseAboutOrgJson<Partial<OrgProvisionItem>>(raw, fallback);
    return parsed.map((item, idx) => {
        const fb = fallback[idx];
        const normalized = normalizeOrgProvision(item, idx);
        if (fb) {
            if (!item.title) {
                normalized.title = fb.title;
            }
            if (!item.basis) {
                normalized.basis = fb.basis;
            }
            if (!normalized.detail && item.detail === undefined) {
                normalized.detail = fb.detail ?? '';
            }
        }
        return normalized;
    });
}
