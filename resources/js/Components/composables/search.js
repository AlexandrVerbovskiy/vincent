export default function useSearch() {

    function convertToArray(object) {
        if (Array.isArray(object)) {
            return object;
        }
        return Object.values(object);
    }

    function searchById(key, object) {
        let data = convertToArray(object);

        return data.find(item => item.id === key);
    }

    return {
        searchById
    }
}
