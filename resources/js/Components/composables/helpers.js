import {ref} from "vue";

export default function useHelpers() {

    const capitalizeWords = (str) => {
        return str.replace(/\b\w/g, char => char.toUpperCase());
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


    return {
        getStringFromKeys,
        capitalizeWords,
    }
}
