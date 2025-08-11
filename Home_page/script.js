
        // Theme Toggle
        function toggleTheme() {
            document.body.setAttribute('data-theme',
                document.body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark'
            );
        }

        // Scroll to Top
        function scrollToTop() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // Show/Hide Scroll to Top Button
        window.addEventListener('scroll', () => {
            const scrollTopBtn = document.querySelector('.scroll-top');
            scrollTopBtn.classList.toggle('show', window.scrollY > 300);
        });

        // Sidebar Toggle
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
        }

        // Close sidebar when clicking outside
        document.addEventListener('click', (event) => {
            const sidebar = document.getElementById('sidebar');
            const hamburger = document.querySelector('.hamburger');
            
            if (!sidebar.contains(event.target) && !hamburger.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        });
// Color Theme Cycling
const colorThemes = ['purple', 'blue', 'green', 'red'];
let currentColorTheme = 0;

function cycleColorTheme() {
    currentColorTheme = (currentColorTheme + 1) % colorThemes.length;
    document.body.setAttribute('data-color-theme', colorThemes[currentColorTheme]);
}

// Initialize default color theme
document.body.setAttribute('data-color-theme', colorThemes[0]);