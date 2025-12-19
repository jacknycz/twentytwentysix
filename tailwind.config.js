module.exports = {
	content: [
		'./*.php',                   // Root theme templates (index.php, front-page.php, etc.)
		'./inc/**/*.php',            // PHP files in inc/
		'./template-parts/**/*.php', // PHP template parts
		'./js/**/*.js',              // Theme JS
	],
	theme: {
		extend: {
			fontFamily: {
				sans: ['Poppins', 'system-ui', 'sans-serif'],
				heading: ['Poppins', 'system-ui', 'sans-serif'],
			},
		},
	},
	plugins: [],
};

