import { Head, Link } from '@inertiajs/react';
import AppLayout from '@/layouts/AppLayout';
import { PaginatedCollection } from '@/types/pagination';
import ProjectData = App.Data.ProjectData;

interface DesignProps {
    projects: PaginatedCollection<ProjectData> & {
        data: App.Data.ProjectData[];
    };
    currentSubcategory: App.Enums.DesignSubcategoryEnum | 'all' | string;
    subcategoryOptions: Record<string, string>;
}

export default function Design({ projects, currentSubcategory, subcategoryOptions }: DesignProps) {
    const categories = [
        { key: 'all', label: 'All', path: '/design' },
        ...Object.entries(subcategoryOptions).map(([key, label]) => ({
            key,
            label,
            path: `/design?subcategory=${key}`
        }))
    ];

    return (
        <AppLayout>
            <Head title="Our Design Works - GST Creative Studio" />

            <div className="min-h-screen bg-gray-50 py-20">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Header */}
                    <div className="text-center mb-12">
                        <h1 className="text-4xl font-bold text-gray-900 mb-4 mt-10">
                            Our Design Works
                        </h1>
                        <p className="text-lg text-gray-600">
                            Posters, banners, social media graphics.
                        </p>
                    </div>

                    {/* Category Tabs */}
                    <div className="flex justify-center mb-12">
                        <div className="flex space-x-8">
                            {categories.map((category) => (
                                <Link
                                    key={category.key}
                                    href={category.path}
                                    className={`px-4 py-2 text-sm font-medium ${
                                        currentSubcategory === category.key
                                            ? 'text-blue-600 border-b-2 border-blue-600'
                                            : 'text-gray-600 hover:text-gray-900'
                                    }`}
                                >
                                    {category.label}
                                </Link>
                            ))}
                        </div>
                    </div>

                    {/* Projects Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                        {projects.data.map((project) => (
                            <div key={project.id ?? undefined} className="bg-white rounded-lg shadow-sm overflow-hidden">
                                <div className="aspect-square bg-gray-200 relative group">
                                    {(project.first_image?.thumb_url || project.first_image?.url) ? (
                                        <img
                                            src={project.first_image?.thumb_url || project.first_image?.url || ''}
                                            alt={project.title}
                                            className="w-full h-full object-cover"
                                        />
                                    ) : (
                                        <div className="w-full h-full flex items-center justify-center">
                                            <span className="text-gray-500">Design</span>
                                        </div>
                                    )}

                                    {/* Image count indicator */}
                                    {project.images && project.images.length > 1 && (
                                        <div className="absolute top-2 right-2 bg-black bg-opacity-70 text-white text-xs px-2 py-1 rounded">
                                            +{project.images.length - 1}
                                        </div>
                                    )}

                                    {/* Hover overlay */}
                                    <div className="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <div className="text-white text-center p-4">
                                            <h3 className="font-semibold mb-2">{project.title}</h3>
                                            <p className="text-sm">{project.description}</p>
                                            {project.images && project.images.length > 0 && (
                                                <p className="text-xs mt-2">
                                                    {project.images.length} image(s)
                                                </p>
                                            )}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* Pagination */}
                    {projects.links && (
                        <div className="mt-8 flex justify-center">
                            {/* Your pagination component here */}
                        </div>
                    )}
                </div>
            </div>
        </AppLayout>
    );
}
