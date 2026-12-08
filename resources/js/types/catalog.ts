export type CatalogProperty = {
    id: number;
    name: string;
    address: string | null;
    available_rooms_count: number;
    min_monthly_rent_rupiah: number | null;
    max_monthly_rent_rupiah: number | null;
    cover_photo_url: string | null;
};

export type CatalogPhoto = {
    id: number;
    url: string;
    is_cover: boolean;
};

export type CatalogRoom = {
    id: number;
    code: string;
    name: string;
    description: string | null;
    monthly_rent_rupiah: number | null;
    facilities: string[];
    photos: CatalogPhoto[];
    cover_photo_url: string | null;
};

export type CatalogFilters = {
    q: string;
    min_price: number | null;
    max_price: number | null;
};

export type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export type PaginatedProperties = {
    data: CatalogProperty[];
    current_page: number;
    last_page: number;
    per_page: number;
    from: number | null;
    to: number | null;
    total: number;
    links?: PaginationLink[];
    prev_page_url: string | null;
    next_page_url: string | null;
};
