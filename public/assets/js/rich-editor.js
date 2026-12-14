document.addEventListener('DOMContentLoaded', () => {
    const editors = document.querySelectorAll('textarea[data-rich-editor]');

    if (!editors.length) {
        return;
    }

    if (typeof window.tinymce === 'undefined') {
        return;
    }

    const common = {
        menubar: false,
        branding: false,
        promotion: false,
        statusbar: false,
        min_height: 320,
        height: 420,
        plugins: 'lists link autoresize code',
        toolbar: 'blocks | bold italic underline | bullist numlist blockquote | link | removeformat | undo redo | code',
        block_formats: 'Paragraph=p; Heading 2=h2; Heading 3=h3; Heading 4=h4',
        invalid_styles: 'color background-color font-size font-family',
        link_default_target: '_blank',
        link_assume_external_targets: 'https',
        content_style:
            'body { font-family: Archivo, Arial, sans-serif; font-size: 16px; line-height: 1.8; color: #171717; margin: 16px; }' +
            'p { margin: 0 0 16px; } h2,h3,h4 { margin: 24px 0 12px; line-height: 1.1; text-transform: uppercase; letter-spacing: -0.5px; }' +
            'blockquote { margin: 20px 0; padding: 12px 16px; border-left: 4px solid #171717; background: #f5f0e6; }' +
            'ul,ol { margin: 0 0 16px 24px; padding: 0; } a { color: #171717; font-weight: 700; }',
        setup: (editor) => {
            const form = editor.getElement().form;

            if (!form) {
                return;
            }

            form.addEventListener('submit', () => {
                editor.save();
            });
        },
    };

    editors.forEach((textarea) => {
        window.tinymce.init({
            ...common,
            target: textarea,
        });
    });
});
