import { Link } from '@inertiajs/react';

export default function Departments() {
    const departments = [
        {
            title: 'Design',
            description: 'Posters, banners, social media graphics',
            link: '/design'
        },
        {
            title: 'Video',
            description: 'Motion graphics, video editing, promotional videos',
            link: '/video'
        },
        {
            title: 'Website',
            description: 'UX/UI design, website templates, web development',
            link: '/website'
        }
    ];

    return (
        <section className="py-20">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 className="text-4xl font-bold text-center text-gray-900 mb-16">
                    Departments We Offer
                </h2>
                <div className="grid grid-cols-1 md:grid-cols-3 gap-12">
                    {departments.map((department, index) => (
                        <div key={index} className="text-center">
                            <h3 className="text-2xl font-bold text-gray-900 mb-4">
                                {department.title}
                            </h3>
                            <p className="text-gray-600 mb-6">
                                {department.description}
                            </p>
                            <Link
                                href={department.link}
                                className="inline-block bg-gray-900 text-white px-6 py-2 rounded hover:bg-gray-800 transition-colors"
                            >
                                Check out
                            </Link>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
