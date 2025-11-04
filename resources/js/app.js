import './bootstrap';
import 'flowbite';
import Swal from 'sweetalert2';
import { createIcons, icons } from 'lucide';

// Expose SweetAlert2 globally if needed in Blade/Livewire scripts
window.Swal = Swal;

// Initialize Lucide icons for elements with data-lucide="..."
document.addEventListener('DOMContentLoaded', () => {
    try {
        createIcons({ icons });
    } catch (e) {
        // no-op
    }
});
