export default function useObjects() {

    function pluckValues(array, key = 'id') {
        if (!array) {
            return null;
        }
        return array.map(obj => obj[key]);
    }

    function trimNulls(array){
        return  array.filter(element => element !== null);
    }

    return {
        pluckValues,
        trimNulls
    }
}
