@php use LakM\Commenter\Helpers; @endphp

<div>
    <div wire:ignore @class([
        'relative dark:text-white dark:bg-black' => !Helpers::isFancyTheme(),
        'relative text-slate-900 dark:text-slate-50 [&_.ql-container.ql-snow]:border-slate-900/[0.08] dark:[&_.ql-container.ql-snow]:border-white/[0.08] [&_.ql-container.ql-snow]:rounded-t-[10px] [&_.ql-container.ql-snow]:border-b-0 [&_.ql-container.ql-snow]:bg-transparent [&_.ql-container.ql-snow]:text-[0.9375rem] [&_.ql-editor.ql-blank::before]:text-slate-400 dark:[&_.ql-editor.ql-blank::before]:text-slate-500 [&_.ql-editor.ql-blank::before]:not-italic [&_.ql-toolbar.ql-snow]:border-slate-900/[0.08] dark:[&_.ql-toolbar.ql-snow]:border-white/[0.08] [&_.ql-toolbar.ql-snow]:rounded-b-[10px] [&_.ql-toolbar.ql-snow]:rounded-t-none [&_.ql-toolbar.ql-snow]:bg-slate-900/[0.03] dark:[&_.ql-toolbar.ql-snow]:bg-white/[0.04] dark:[&_.ql-stroke]:stroke-slate-400 dark:[&_.ql-fill]:fill-slate-400 dark:[&_.ql-picker]:text-slate-400 dark:[&_.ql-picker-options]:bg-[#181f30] dark:[&_.ql-picker-options]:border-white/10' => Helpers::isFancyTheme(),
    ])>
        <div @click.stop id="{{ $editorId }}" class="min-h-32 rounded-sm rounded-t-none pointer-events"></div>
        <div id="{{ $toolbarId }}" class="w-full"></div>

        <div
            x-data="{ show: false }"
            @click.outside="if(show){$wire.dispatch('user-not-mentioned-' + '{{ $editorId }}'); show=false}"
            @user-mentioned-{{ $editorId }}.window="show=true"
            @user-not-mentioned-{{ $editorId }}.window="show=false"
            @user-selected-{{ $editorId }}.window="show=false"
            @keyup.escape.window="if(show){$wire.dispatch('user-not-mentioned-' + '{{ $editorId }}'); show=false}"
            class="absolute bottom-48 start-0 z-10 w-full"
        >
            <livewire:user-list :$guestModeEnabled :$editorId />
        </div>
    </div>

    @script
    <script>
        let editorConfig = @js(config('commenter.editor_config'));
        const quill = new Quill(`#${$wire.editorId}`, editorConfig);

        const editorElm = document.querySelector(`#${$wire.editorId} .ql-editor`);
        editorElm.innerHTML = $wire.text;

        const toolbarOptions = editorConfig.modules.toolbar;

        if ( toolbarOptions|| (Array.isArray(toolbarOptions) && toolbarOptions.length > 0)) {
            const toolbarParentElm = document.querySelector(`#${$wire.toolbarId}`);
            const toolbars = Array.from(document.querySelector('.ql-toolbar'));
            toolbarParentElm.append(toolbars.slice(-1));
        }

        if (@js($disableEditor)) {
            quill.disable();
        }

        const showUserList = () => {
            let userMentioned = false;

            return (content, $wire) => {
                let subContent = content.split(' ').slice(-1);

                if (subContent.toString()[0] === '@') {
                    $wire.dispatch('user-mentioned-' + $wire.editorId, {
                        id: $wire.editorId,
                        content: subContent.toString().slice(1),
                    });
                    userMentioned = true;
                } else if (userMentioned) {
                    $wire.dispatch('user-not-mentioned-' + $wire.editorId);
                    userMentioned = false;
                }
            };
        };

        let showListFunc = showUserList();

        const handleEditorTextChange = (editorElement, $wire) => {
            let html = editorElement.innerHTML;

            if (html === '<p><br></p>' || html === '') {
                $wire.text = '';
                return;
            }
            $wire.text = html;

            debounce(() => showListFunc(editorElement.textContent, $wire))();
        };

        const onMentionedUserSelected = (e, quill, editorElm) => {
            const span = document.createElement('strong');
            const textnode = document.createTextNode(e.detail.name + ' ');
            const lastChild = editorElm.lastChild;
            span.appendChild(textnode);

            lastChild.append(span);

            quill.update();

            quill.setSelection(quill.getLength(), 0);
            quill.format('bold', false);
        };

        quill.on('text-change', () => handleEditorTextChange(editorElm, $wire));

        Livewire.on('user-selected-' + $wire.editorId, () =>
            onMentionedUserSelected(event, quill, editorElm),
        );

        Livewire.on(`reset-editor-${@js($id)}`, (event) => {
            editorElm.innerHTML = event.value;
        });

        Livewire.on(`disable-editor-${@js($id)}`, (event) => {
            quill.disable();
        });
    </script>
    @endscript
</div>
