export default function HowToSubmit() {
    const steps = [
        {
            number: 1,
            title: 'Choose Department',
            description: 'Select your preferred service: Design, Video, or Website'
        },
        {
            number: 2,
            title: 'Fill Contact Form',
            description: 'Provide your details and project requirements'
        },
        {
            number: 3,
            title: 'Review & Quote',
            description: 'We review your request and provide a detailed quote'
        },
        {
            number: 4,
            title: 'Start Project',
            description: 'Once approved, we begin working on your project'
        }
    ];

    return (
        <section className="py-20">
            <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <h2 className="text-4xl font-bold text-center text-gray-900 mb-16">
                    How to Submit Your Request
                </h2>
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    {steps.map((step) => (
                        <div key={step.number} className="text-center">
                            <div className="w-16 h-16 bg-blue-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                                {step.number}
                            </div>
                            <h3 className="text-lg font-semibold text-gray-900 mb-2">
                                {step.title}
                            </h3>
                            <p className="text-gray-600">
                                {step.description}
                            </p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}
