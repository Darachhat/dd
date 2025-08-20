export default function AfterBooking() {
    const processSteps = [
        'Team review and assignment',
        'Designer allocation based on expertise',
        'Project timeline creation',
        'Regular progress updates',
        'Quality assurance check',
        'Delivery based on your deadline'
    ];

    return (
        <section className="bg-gray-50 py-20">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 className="text-4xl font-bold text-gray-900 mb-8">
                    After You Book an Appointment
                </h2>
                <p className="text-xl text-gray-600 max-w-3xl mx-auto mb-12">
                    Our team will review, assign a designer, and deliver based on your deadline.
                </p>

                {/* Process Steps */}
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 max-w-4xl mx-auto">
                    {processSteps.map((step, index) => (
                        <div key={index} className="bg-white p-6 rounded-lg shadow-sm">
                            <div className="w-8 h-8 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-bold mx-auto mb-3">
                                {index + 1}
                            </div>
                            <p className="text-gray-700">{step}</p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
