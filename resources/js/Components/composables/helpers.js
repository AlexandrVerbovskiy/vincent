export default function useHelpers() {

    const capitalizeWords = (str) => {
        return str.replace(/\b\w/g, char => char.toUpperCase());
    }

    const getStringFromObjectValues = (titleParts,item,separator = '') => {
        let result = '';

        titleParts.forEach((key, index) => {
            const keys = key.split('.');
            let value = item;

            for (const k of keys) {
                if (value !== null && value !== undefined) {
                    if (Array.isArray(value)) {
                        const arrayValues = value.map(item => item[k]);
                        value = arrayValues.join(separator);
                    } else {
                        value = value[k];
                    }
                } else {
                    value = null;
                    break;
                }
            }

            if (value !== null && value !== undefined) {
                result += value;
            }

            if (index < titleParts.length - 1) {
                result += separator;
            }
        });

        return result;
    }

    const getStringFromKeys = (titleParts,item,separator = '') => {
        let result = '';

        titleParts.forEach((key, index) => {
            if (item.hasOwnProperty(key) && item[key] !== null) {
                result += item[key];
                if (index < titleParts.length - 1) {
                    result += separator;
                }
            }
        });

        return result;
    }

    const getErrorKeyFromLabel = (label) => {
       return label.toLowerCase().replace(' ','_');
    }

    return {
        getStringFromKeys,
        capitalizeWords,
        getStringFromObjectValues,
        getErrorKeyFromLabel,
    }
}
