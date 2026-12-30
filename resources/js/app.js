import Alpine from 'alpinejs';
import {
    createIcons,
    CircleAlert,
    CircleCheck,
    Building2,
    Globe,
    LayoutDashboard,
    LogOut,
    Menu,
    Plus,
    UsersRound,
    X,
} from 'lucide';

window.Alpine = Alpine;
Alpine.start();

createIcons({
    icons: {
        CircleAlert,
        CircleCheck,
        Building2,
        Globe,
        LayoutDashboard,
        LogOut,
        Menu,
        Plus,
        UsersRound,
        X,
    },
    attrs: { 'aria-hidden': 'true' },
});

// Blocks double submissions and shows progress while the server responds.
document.addEventListener('submit', (event) => {
    if (event.defaultPrevented) {
        return;
    }

    const button = event.submitter;

    if (button) {
        // Deferred because disabled buttons are left out of the form data.
        setTimeout(() => {
            button.disabled = true;
            button.setAttribute('aria-busy', 'true');

            if (button.dataset.loading) {
                button.textContent = button.dataset.loading;
            }
        });
    }
});

// Pages restored from the back/forward cache must not keep blocked buttons.
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});
