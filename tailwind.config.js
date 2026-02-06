/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                primary: '#FCA311', // Golden Yellow
                secondary: '#334155', // Slate 700
                accent: '#ff4081', // Metric spikes / alerts
                'bg-dark': '#f8fafc', // Slate 50
                'bg-card': '#ffffff',
                'text-main': '#111827', // Gray 900
                'text-muted': '#4b5563', // Gray 600
                gray: {
                    900: '#111827',
                    800: '#1f2937',
                    700: '#374151',
                    600: '#4b5563',
                    500: '#6b7280',
                }
            },
            fontFamily: {
                sans: ['Inter', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
