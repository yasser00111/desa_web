export interface VillageInfo {
    name: string;
    district: string;
    regency: string;
    province: string;
    office_address?: string | null;
    postal_code?: string | null;
    email?: string | null;
    phone?: string | null;
    whatsapp?: string | null;
    tagline?: string | null;
    logo_path?: string | null;
    latitude?: string | number | null;
    longitude?: string | number | null;
    is_demo?: boolean;
}

export interface FlashData {
    success?: string | null;
    error?: string | null;
    receipt?: {
        type: string;
        number: string;
        pin: string;
        service?: string;
    } | null;
}

export interface SharedProps {
    village: VillageInfo | null;
    settings: Record<string, string>;
    flash: FlashData;
    [key: string]: unknown;
}

export interface MapCategoryItem {
    id: number;
    name: string;
    slug: string;
    color_hex: string;
    icon_name: string;
}

export interface MapLocationItem {
    id: number;
    map_category_id: number;
    name: string;
    address?: string | null;
    description?: string | null;
    photo_path?: string | null;
    latitude: string | number;
    longitude: string | number;
    related_url?: string | null;
    is_demo?: boolean;
    category?: MapCategoryItem;
}

export interface MapBoundaryItem {
    id: number;
    name: string;
    boundary_type: string;
    geojson_coordinates: [number, number][];
    stroke_color: string;
    fill_color: string;
    fill_opacity: string | number;
    is_demo?: boolean;
}

export function formatRupiah(amount: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        maximumFractionDigits: 0,
    }).format(amount || 0);
}
