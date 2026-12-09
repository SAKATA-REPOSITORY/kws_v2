export interface FamilyMember {
    id: number | string;
    name: string;
    alias?: string;
    gender: 'male' | 'female';
    generation: number;
    photo?: string;
    birthDate?: string;
    birthPlace?: string;
    spouse?: string;
    parents?: string;
    childrenCount?: number;
    notes?: string;
    children?: FamilyMember[];
}

export const demoTree: FamilyMember = {
    id: 1,
    name: 'Mbah Sukapura',
    alias: 'Generasi Pertama (Pendiri)',
    gender: 'male',
    generation: 1,
    photo: '',
    birthDate: '1935',
    birthPlace: 'Sukapura',
    spouse: 'Ny. Sukapura',
    childrenCount: 3,
    notes: 'Leluhur perintis keluarga besar Sukapura yang menjadi akar keturunan seluruh keluarga besar.',
    children: [
        {
            id: 2,
            name: 'H. Ahmad Sukapura',
            alias: 'Putra Sulung',
            gender: 'male',
            generation: 2,
            birthDate: '1960',
            birthPlace: 'Sukapura',
            spouse: 'Hj. Siti Aminah',
            parents: 'Mbah Sukapura & Ny. Sukapura',
            childrenCount: 2,
            notes: 'Tokoh masyarakat dan pembina paguyuban wargi Sukapura.',
            children: [
                {
                    id: 5,
                    name: 'Fikri Haikal',
                    alias: 'Cucu Pertama',
                    gender: 'male',
                    generation: 3,
                    birthDate: '1988',
                    birthPlace: 'Tasikmalaya',
                    parents: 'H. Ahmad Sukapura & Hj. Siti Aminah',
                    notes: 'Generasi penerus yang menginisiasi digitalisasi silsilah KWS.',
                },
                {
                    id: 6,
                    name: 'Aisyah Putri',
                    alias: 'Cucu Kedua',
                    gender: 'female',
                    generation: 3,
                    birthDate: '1992',
                    birthPlace: 'Bandung',
                    spouse: 'Budi Santoso',
                    parents: 'H. Ahmad Sukapura & Hj. Siti Aminah',
                    notes: 'Alumni Universitas Padjadjaran, aktif dalam dokumentasi arsip.',
                },
            ],
        },
        {
            id: 3,
            name: 'Hj. Fatimah',
            alias: 'Putri Kedua',
            gender: 'female',
            generation: 2,
            birthDate: '1964',
            birthPlace: 'Sukapura',
            spouse: 'H. Ridwan',
            parents: 'Mbah Sukapura & Ny. Sukapura',
            childrenCount: 1,
            notes: 'Pendidik dan pemerhati catatan riwayat keluarga.',
            children: [
                {
                    id: 7,
                    name: 'Rizky Ramadhan',
                    alias: 'Cucu Ketiga',
                    gender: 'male',
                    generation: 3,
                    birthDate: '1995',
                    birthPlace: 'Tasikmalaya',
                    parents: 'H. Ridwan & Hj. Fatimah',
                    notes: 'Praktisi teknologi dan pengembang arsip silsilah.',
                },
            ],
        },
        {
            id: 4,
            name: 'Drs. Bambang',
            alias: 'Putra Bungsu',
            gender: 'male',
            generation: 2,
            birthDate: '1970',
            birthPlace: 'Sukapura',
            spouse: 'Ratna Dewi',
            parents: 'Mbah Sukapura & Ny. Sukapura',
            childrenCount: 1,
            notes: 'Wiraswasta di bidang kerajinan dan pegiat kebudayaan Sukapura.',
            children: [
                {
                    id: 8,
                    name: 'Dimas Kurnia',
                    alias: 'Cucu Keempat',
                    gender: 'male',
                    generation: 3,
                    birthDate: '2001',
                    birthPlace: 'Sukapura',
                    parents: 'Drs. Bambang & Ratna Dewi',
                    notes: 'Generasi muda yang sedang menempuh pendidikan perguruan tinggi.',
                },
            ],
        },
    ],
};

export function flattenMembers(member: FamilyMember): FamilyMember[] {
    const list: FamilyMember[] = [member];
    if (member.children && member.children.length > 0) {
        for (const child of member.children) {
            list.push(...flattenMembers(child));
        }
    }
    return list;
}

export const defaultMembers: FamilyMember[] = flattenMembers(demoTree);
