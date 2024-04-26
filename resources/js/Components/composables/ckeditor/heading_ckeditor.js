// heading_ckeditor.js
import {ClassicEditor as HeadingEditorBase} from '@ckeditor/ckeditor5-editor-classic';

import {Essentials} from '@ckeditor/ckeditor5-essentials';
import {Autoformat} from '@ckeditor/ckeditor5-autoformat';
import {Bold, Italic, Underline} from '@ckeditor/ckeditor5-basic-styles';
import {Heading} from '@ckeditor/ckeditor5-heading';
import {Paragraph} from '@ckeditor/ckeditor5-paragraph';
import {FontSize, FontFamily, FontColor, FontBackgroundColor} from '@ckeditor/ckeditor5-font';
import {Alignment} from '@ckeditor/ckeditor5-alignment';
import {PasteFromOffice, MSWordNormalizer} from "@ckeditor/ckeditor5-paste-from-office";
import {Clipboard, PastePlainText} from '@ckeditor/ckeditor5-clipboard';
import {TableClipboard} from "@ckeditor/ckeditor5-table";
import {RemoveFormat} from '@ckeditor/ckeditor5-remove-format';

export default class ClassicEditor extends HeadingEditorBase {
}

ClassicEditor.builtinPlugins = [
    Essentials,
    Heading,
    Autoformat,
    Bold,
    Italic,
    Paragraph,
    FontFamily,
    FontSize,
    FontColor,
    FontBackgroundColor,
    Alignment,
    PasteFromOffice,
    MSWordNormalizer,
    Clipboard,
    PastePlainText,
    TableClipboard,
    RemoveFormat,
    Underline,
];

const fontSizeOptions = {
    options: [
        {
            title: '8px',
            model: '8px',
        },
        {
            title: '12px',
            model: '12px',
        },
        {
            title: '14px',
            model: '14px',
        },
        {
            title: '16px',
            model: '16px',
        },
        {
            title: '20px',
            model: '20px',
        },
        {
            title: '24px',
            model: '24px',
        },
        {
            title: '28px',
            model: '28px',
        },
        {
            title: '32px',
            model: '32px',
        },
    ],
};

const colorConfigs = {
    colors: [
        {color: '#000000', label: 'Black'},
        {color: '#4D4D4D', label: 'Dim grey'},
        {color: '#999999', label: 'Grey'},
        {color: '#E6E6E6', label: 'Light grey'},
        {color: '#FFFFFF', label: 'White', hasBorder: true},
        {color: '#FF4040', label: 'Red'},
        {color: '#FFB340', label: 'Orange'},
        {color: '#FFFF40', label: 'Yellow'},
        {color: '#B3FF40', label: 'Light green'},
        {color: '#40FF40', label: 'Green'},
        {color: '#40FFBF', label: 'Aquamarine'},
        {color: '#40BFFF', label: 'Turquoise'},
        {color: '#407FFF', label: 'Light blue'},
        {color: '#4040FF', label: 'Blue'},
        {color: '#BF40FF', label: 'Purple'}
    ],
    colorPicker: {
        format: 'hex',
    },
    documentColors: 0,
};

ClassicEditor.defaultConfig = {
    fontColor: colorConfigs,
    fontBackgroundColor: colorConfigs,
    fontSize: fontSizeOptions,
    toolbar: {
        items: [
            'undo', 'redo',
            '|', 'heading',
            '|', 'bold', 'italic', 'underline',
            '|', 'fontsize', 'fontColor', 'fontBackgroundColor',
            '|', 'alignment:left', 'alignment:center', 'alignment:right',
            '|', 'removeFormat',
        ]
    },
    styles: {
        'min-height': '400px',
    },
    language: 'en',
};
