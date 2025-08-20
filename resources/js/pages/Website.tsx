import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/AppLayout';

interface Project {
    id: number;
    title: string;
    description: string;
    image_path: string;
}

interface WebsiteProps {
    projects: {
        data: Project[];
        links: any[];
    };
}

export default function Website({ projects }: WebsiteProps) {
    return (
        <AppLayout>
            <Head title="Website Designs - GST Creative Studio" />

            <div className="min-h-screen bg-gray-50 py-20">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    {/* Header */}
                    <div className="text-center mb-12">
                        <h1 className="text-4xl font-bold text-gray-900 mb-4">
                            Website Designs
                        </h1>
                        <p className="text-lg text-gray-600">
                            UX/UI
                        </p>
                    </div>

                    {/* Projects Grid */}
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5 gap-6">
                        {projects.data.map((project) => (
                            <div key={project.id} className="bg-white rounded-lg shadow-sm overflow-hidden">
                                <div className="aspect-square bg-gray-200 relative">
                                    {project.image_path ? (
                                        <img
                                            src={`/storage/${project.image_path}`}
                                            alt={project.title}
                                            className="w-full h-full object-cover"
                                        />
                                    ) : (
                                        <div className="w-full h-full flex items-center justify-center">
                                            <span className="text-gray-500">Website Image</span>
                                        </div>
                                    )}
                                    <div className="absolute inset-0 bg-black bg-opacity-50 opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <div className="text-white text-center p-4">
                                            <h3 className="font-semibold mb-2">{project.title}</h3>
                                            <p className="text-sm">{project.description}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))}

                        {/* Add 20 placeholder items if we don't have enough projects */}
                        {projects.data.length < 20 && Array.from({ length: 20 - projects.data.length }).map((_, index) => (
                            <div key={`placeholder-${index}`} className="bg-white rounded-lg shadow-sm overflow-hidden">
                                <div className="aspect-square bg-gray-200 relative">
                                    <div className="w-full h-full flex items-center justify-center">
                                        <span className="text-gray-500">Website Image</span>
                                    </div>
                                    <div className="absolute inset-0 bg-black bg-opacity-50 opacity-0 hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                        <div className="text-white text-center p-4">
                                            <h3 className="font-semibold mb-2">Website Design</h3>
                                            <p className="text-sm">Beautiful UX/UI design.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
