import useHelpers from "@/Components/composables/helpers.js";
const {getStringFromObjectValues} = useHelpers();

export default function useParties() {

    const getPartyRawData = (item) => {
       return  getStringFromObjectValues(
            ['name', 'city.name', 'streets.name', 'email'],
            item,
            "\n"
        );
    }

    return {
        getPartyRawData,
    }
}
