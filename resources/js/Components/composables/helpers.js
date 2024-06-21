import {ref} from "vue";

export default function useHelpers() {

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
        getStringFromKeys
    }
}
