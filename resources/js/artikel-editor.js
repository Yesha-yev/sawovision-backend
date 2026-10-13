import Quill from 'quill';
import 'quill/dist/quill.snow.css';

const container = document.getElementById('editor');
const input = document.getElementById('content');

if (container && input) {
    const quill = new Quill(container, {
        theme: 'snow',
        placeholder: 'Tulis isi artikel di sini...',
        modules: {
            toolbar: [
                [{ header: [2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                [{ indent: '-1' }, { indent: '+1' }],
                [{ align: [] }],
                ['blockquote', 'link'],
                ['clean'],
            ],
        },
    });

    // Muat isi awal (saat ubah artikel, atau setelah validasi gagal)
    if (input.value.trim() !== '') {
        quill.setContents(quill.clipboard.convert({ html: input.value }), 'silent');
    }

    
    input.form.addEventListener('submit', () => {
        input.value = quill.getText().trim() === ''
            ? ''
            : quill.getSemanticHTML().replaceAll('&nbsp;', ' ');
    });
}
