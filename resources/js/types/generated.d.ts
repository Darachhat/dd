declare namespace App.Data {
export type CategoryData = {
id: number;
name: string;
is_active: boolean;
};
export type ContactData = {
id: number | null;
email: string;
name: string;
phone: string | null;
category_id: number;
message: string;
status: App.Enums.ContactStatusEnum;
created_at: string | null;
updated_at: string | null;
};
export type MediaData = {
id: number | null;
name: string;
file_name: string;
mime_type: string;
size: number;
human_readable_size: string;
collection_name: string;
url: string;
thumb_url: string | null;
medium_url: string | null;
large_url: string | null;
created_at: string | null;
};
export type ProjectData = {
id: number | null;
title: string;
description: string;
category_id: number;
subcategory_id: number | null;
category: App.Data.CategoryData | null;
subcategory: App.Data.SubcategoryData | null;
is_featured: boolean;
images: any | null;
videos: any | null;
first_image: App.Data.MediaData | null;
first_video: App.Data.MediaData | null;
created_at: string | null;
updated_at: string | null;
};
export type SubcategoryData = {
id: number;
category_id: number;
name: string;
is_active: boolean;
};
}
declare namespace App.Enums {
export type CategoryEnum = 'Design' | 'Video' | 'Website';
export type ContactStatusEnum = 'Not yet' | 'Done';
export type DesignSubcategoryEnum = 'posters' | 'banners' | 'social-media';
}
