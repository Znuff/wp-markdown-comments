(function($) {
    'use strict';
    
    $(document).ready(function() {
        const commentField = $('#comment');
        if (!commentField.length) return;
        
        const config = window.wpMarkdownComments || {};
        
        if (config.showToolbar) {
            insertMarkdownToolbar(commentField);
        }
        
        if (config.livePreview) {
            insertPreviewPane(commentField);
        }
    });
    
    function insertMarkdownToolbar(textarea) {
        const toolbar = $('<div class="markdown-toolbar"></div>');
        
        const buttons = [
            {label: 'B', title: 'Bold', wrap: ['**', '**']},
            {label: 'I', title: 'Italic', wrap: ['*', '*']},
            {label: 'Code', title: 'Code', wrap: ['`', '`']},
            {label: 'Link', title: 'Link', wrap: ['[', '](url)']},
            {label: 'Quote', title: 'Quote', prefix: '> '},
            {label: 'List', title: 'List', prefix: '- '},
            {label: 'H2', title: 'Heading', prefix: '## '}
        ];
        
        buttons.forEach(function(btn) {
            const button = $('<button type="button" class="markdown-btn"></button>')
                .attr('title', btn.title)
                .text(btn.label)
                .on('click', function(e) {
                    e.preventDefault();
                    applyMarkdown(textarea[0], btn);
                });
            toolbar.append(button);
        });
        
        textarea.before(toolbar);
    }
    
    function applyMarkdown(textarea, btn) {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selectedText = textarea.value.substring(start, end);
        const beforeText = textarea.value.substring(0, start);
        const afterText = textarea.value.substring(end);
        
        let newText;
        let newCursorPos;
        
        if (btn.wrap) {
            newText = beforeText + btn.wrap[0] + selectedText + btn.wrap[1] + afterText;
            newCursorPos = end + btn.wrap[0].length + btn.wrap[1].length;
        } else if (btn.prefix) {
            const lines = selectedText.split('\n');
            const prefixedLines = lines.map(line => btn.prefix + line).join('\n');
            newText = beforeText + prefixedLines + afterText;
            newCursorPos = start + prefixedLines.length;
        }
        
        textarea.value = newText;
        textarea.setSelectionRange(newCursorPos, newCursorPos);
        textarea.focus();
        
        $(textarea).trigger('input');
    }
    
    function insertPreviewPane(textarea) {
        const previewToggle = $('<button type="button" class="markdown-preview-toggle" style="filter: saturate(0.5); margin-right: 10px;">Preview</button>');
        const previewPane = $('<div class="markdown-preview" style="display:none;"></div>');
        
        // Find the form-submit container and insert preview button before submit button
        const formSubmit = textarea.closest('form').find('.form-submit');
        if (formSubmit.length) {
            formSubmit.prepend(previewToggle);
        } else {
            // Fallback: insert after textarea if form-submit not found
            textarea.after(previewToggle);
        }
        
        // Insert preview pane after textarea
        textarea.after(previewPane);
        
        let isPreviewVisible = false;
        
        previewToggle.on('click', function(e) {
            e.preventDefault();
            isPreviewVisible = !isPreviewVisible;
            
            if (isPreviewVisible) {
                updatePreview(textarea.val(), previewPane);
                previewPane.show();
                previewToggle.text('Edit');
            } else {
                previewPane.hide();
                previewToggle.text('Preview');
            }
        });
        
        let typingTimer;
        textarea.on('input', function() {
            if (!isPreviewVisible) return;
            
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function() {
                updatePreview(textarea.val(), previewPane);
            }, 500);
        });
    }
    
    function updatePreview(markdown, previewPane) {
        if (!markdown.trim()) {
            previewPane.html('<p><em>Nothing to preview</em></p>');
            return;
        }
        
        $.ajax({
            url: wpMarkdownComments.ajaxUrl,
            type: 'POST',
            data: {
                action: 'wp_markdown_preview',
                nonce: wpMarkdownComments.nonce,
                content: markdown
            },
            success: function(response) {
                if (response.success) {
                    previewPane.html(response.data.html);
                } else {
                    previewPane.html('<p><em>Preview error</em></p>');
                }
            },
            error: function() {
                previewPane.html('<p><em>Preview error</em></p>');
            }
        });
    }
    
})(jQuery);
