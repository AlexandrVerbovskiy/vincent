export default function useSearch() {

    function convertToArray(object) {
        if (Array.isArray(object)) {
            return object;
        }
        return Object.values(object);
    }

    function searchById(key, object) {
        if (!object){
            return null;
        }

        let data = convertToArray(object);

        let founded = data.find(item => item.id === key);

        if (founded) {
            return founded;
        }

        return null;
    }

    return {
        searchById
    }
}
