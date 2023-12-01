// heading_ckeditor.js
import {ClassicEditor as HeadingEditorBase} from '@ckeditor/ckeditor5-editor-classic';

import {Essentials} from '@ckeditor/ckeditor5-essentials';
import {Autoformat} from '@ckeditor/ckeditor5-autoformat';
import {Bold, Italic} from '@ckeditor/ckeditor5-basic-styles';
import {Heading} from '@ckeditor/ckeditor5-heading';
import {Paragraph} from '@ckeditor/ckeditor5-paragraph';
import {FontSize, FontFamily, FontColor, FontBackgroundColor} from '@ckeditor/ckeditor5-font';
import {Alignment} from '@ckeditor/ckeditor5-alignment';
import {PasteFromOffice, MSWordNormalizer} from "@ckeditor/ckeditor5-paste-from-office";
import {Clipboard, PastePlainText} from '@ckeditor/ckeditor5-clipboard';
import {TableClipboard} from "@ckeditor/ckeditor5-table";
import { RemoveFormat } from '@ckeditor/ckeditor5-remove-format';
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
];

const fontSizeOptions = [
    {
        title: '8px',
        model: '8px',
    },
    {
        title: '12px',
        model: '12px',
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
];

const colorConfigs = {
    colors: [
        { color: 'rgb(0, 0, 0)', label: 'Black' },
        { color: 'rgb(77, 77, 77)', label: 'Dim grey' },
        { color: 'rgb(153, 153, 153)', label: 'Grey' },
        { color: 'rgb(230, 230, 230)', label: 'Light grey' },
        { color: 'rgb(255, 255, 255)', label: 'White', hasBorder: true },
        { color: 'rgb(255, 64, 64)', label: 'Red' },
        { color: 'rgb(255, 179, 64)', label: 'Orange' },
        { color: 'rgb(255, 255, 64)', label: 'Yellow' },
        { color: 'rgb(179, 255, 64)', label: 'Light green' },
        { color: 'rgb(64, 255, 64)', label: 'Green' },
        { color: 'rgb(64, 255, 191)', label: 'Aquamarine' },
        { color: 'rgb(64, 191, 255)', label: 'Turquoise' },
        { color: 'rgb(64, 127, 255)', label: 'Light blue' },
        { color: 'rgb(64, 64, 255)', label: 'Blue' },
        { color: 'rgb(191, 64, 255)', label: 'Purple' }
    ],
    colorPicker: {
        format: 'rgb',
    },
};

ClassicEditor.defaultConfig = {
    fontColor: colorConfigs,
    fontBackgroundColor: colorConfigs,
    fontSize: {
        options: fontSizeOptions,
    },
    toolbar: {
        items: [
            'undo', 'redo',
            '|', 'heading',
            '|', 'bold', 'italic',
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
