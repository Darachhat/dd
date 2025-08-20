export default function WhyChooseUs() {
    const features = [
        'Fast turnaround times',
        'Reliable and professional service',
        'Creative and innovative designs',
        'Always deliver on time',
        'High-quality results',
        'Experienced team'
    ];

    return (
        <section className="bg-gray-50 py-20">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 className="text-4xl font-bold text-gray-900 mb-8">
                    Why Choose Us?
                </h2>
                <p className="text-xl text-gray-600 max-w-3xl mx-auto mb-12">
                    Fast, reliable, creative, and always on time with high-quality results.
                </p>

                {/* Feature Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-4xl mx-auto">
                    {features.map((feature, index) => (
                        <div key={index} className="flex items-center justify-center">
                            <div className="flex items-center space-x-3">
                                <div className="w-2 h-2 bg-blue-600 rounded-full"></div>
                                <span className="text-gray-700 font-medium">{feature}</span>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
