import {ref} from "vue";

export default function useCertificatesButton() {
    let certificateButton = ref({
        title: 'Certificates',
        headerModal: `Certificates`,
        icon: 'mdi mdi-file-certificate-outline',
    });

    return {
        certificateButton,
    }
}
