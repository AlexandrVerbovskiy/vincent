export default function useObjects() {

    function pluckValues(array, key = 'id') {
        if (!array) {
            return null;
        }
        return array.map(obj => obj[key]);
    }

    return {
        pluckValues
    }
}
