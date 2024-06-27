<script setup>
import {ref, watch} from 'vue';
import UEditDialog from "@/Components/UComponent/UEditDialog.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UForm from "@/Components/UComponent/Form/UForm.vue";
import {useForm} from "@inertiajs/vue3";
import UAutocomplete from "@/Components/UComponent/Form/UAutocomplete.vue";
import useModels from "@/Components/composables/models/models.js";
import ULazyAutocompleteInput from "@/Components/UComponent/Form/ULazyAutocompleteInput.vue";
import UDatePicker from "@/Components/UComponent/Form/UDatePicker.vue";
import UMultipleInput from "@/Components/UComponent/Form/UMultipleInput.vue";
import OperationSnippetModal from "@/Components/Table/Parts/Operation/OperationSnippetModal.vue";

const {models, getModels} = useModels();

const emits = defineEmits([
    'on:response',
])

const props = defineProps({
    item: {
        type: Object,
    },
    action: {
        type: String,
        required: true,
    },
    headerForm: {
        type: String,
        required: true,
    },
    routeName: {
        type: String,
        required: true,
    },
    button: {
        title: {
            type: String,
        },
        icon: {
            type: String,
            default: 'mdi mdi-text-box-edit-outline',
        },
    },
    disabled: Boolean,
    buttonTooltip: String,
});

const dialog = ref(false);

const errors = ref({});

const getErrors = (value) => {
    errors.value = value;
}

const getResponse = (response) => {
    emits('on:response', response);
}

watch(dialog, (open) => {
    if (open) {
        prepareForm();
    }
})

// changed
const form = useForm({
    name: null,
    deposit: null,
    next_payment_1: null,
    next_payment_2: null,
    next_payment_3: null,
    next_payment_4: null,
    next_payment_5: null,
    balance: null,
    payment_count: 2,
    payment_type: 'TT',
    payment_suffix: 'at sight',
});

const prepareForm = () => {
    if (props.item) {
        form.name = props.item.name;
        form.deposit = props.item.deposit;
        form.next_payment_1 = props.item.next_payment_1;
        form.next_payment_2 = props.item.next_payment_2;
        form.next_payment_3 = props.item.next_payment_3;
        form.next_payment_4 = props.item.next_payment_4;
        form.next_payment_5 = props.item.next_payment_5;
        form.balance = props.item.balance;
        form.payment_count = props.item.payment_count;
        form.payment_type = props.item.payment_type;
        form.payment_suffix = props.item.payment_suffix;

        renderNextPayments(props.item);
    }

}

const renderNextPayments = (item) => {
    let payments = [
        item.next_payment_1,
        item.next_payment_2,
        item.next_payment_3,
        item.next_payment_4,
        item.next_payment_5,
    ]

    nextPayments.value = payments.filter(payment => payment !== null);
};

const updateSlugName = () => {
    let payments = [
        form.deposit,
        form.next_payment_1,
        form.next_payment_2,
        form.next_payment_3,
        form.next_payment_4,
        form.next_payment_5,
        form.balance,
    ];

    const filteredPayments = payments.filter(str => str !== null).join('/');

    form.name = `${filteredPayments} ${form.payment_type} ${form.payment_suffix}`;
};

const updateNextPayments = () => {
    for (let i = 1; i <= 5; i++) {
        if (nextPayments.value[i - 1]) {
            form[`next_payment_${i}`] = nextPayments.value[i - 1];
        } else {
            form[`next_payment_${i}`] = null;
        }
    }

    form.payment_count = nextPayments.value.length + 2;
};

const nextPayments = ref([]);

const resetNextPayment = (key) => {
    nextPayments.value.splice(key, 1);
}

const addPayment = () => {
    nextPayments.value.push(null);
};

watch([form, nextPayments], () => {
    updateSlugName();
    updateNextPayments();
}, {deep: true});
</script>

<template>
    <UEditDialog
        v-model:dialog="dialog"
        :button="button"
        :disabled="disabled"
        :button-tooltip="buttonTooltip"
    >
        <UForm
            :action="action"
            :header-form="headerForm"
            :route-name="routeName"
            :item="item"

            v-model:form="form"
            @on:errors="getErrors"
            @on:response="getResponse"
            @close:form="dialog = false"
        >
            <!-- Name -->
            <UInput
                class="col-sm"
                v-model="form.name"
                :error="errors['name']"
                readonly
            >
                Preview
            </UInput>

<!--            for adding next payments -->
<!--            &lt;!&ndash; Add next payment&ndash;&gt;-->
<!--            <div-->
<!--                v-if="nextPayments.length < 5"-->
<!--                style="display:-->
<!--                flex;justify-content: end;"-->
<!--            >-->
<!--                <button-->
<!--                    @click.prevent="addPayment"-->
<!--                    class="btn btn-outline-primary"-->
<!--                    type="button"-->
<!--                >-->
<!--                    Add next payment-->
<!--                </button>-->
<!--            </div>-->

            <!-- Deposit -->
            <UInput
                class="col-sm-12"
                type="number"
                v-model="form.deposit"
                :error="errors['deposit']"
            >
                Deposit
            </UInput>

            <!-- Next Payments -->
            <div>
                <UMultipleInput
                    v-for="( value, key ) in nextPayments"
                    :label="`Next Payment ` + (key + 1)"
                >
                    <UInput
                        class="multi-input-first col-sm"
                        without-label
                        type="number"
                        v-model="nextPayments[key]"
                    />
                    <button
                        @click.prevent="resetNextPayment(key)"
                        type="button"
                        style="height: 36px"
                        class="btn btn-danger create-input-btn d-flex align-center"
                    >
                        <i class="mdi mdi-delete-forever-outline" style="font-size: 17px"></i>
                    </button>
                </UMultipleInput>
            </div>

            <!-- Balance -->
            <UInput
                class="col-sm-12"
                type="number"
                v-model="form.balance"
                :error="errors['balance']"
            >
                Balance
            </UInput>

            <!-- Payment Type -->
            <UInput
                class="col-sm-12"
                v-model="form.payment_type"
                :error="errors['payment_type']"
            >
                Payment Type
            </UInput>

            <!-- Payment Suffix -->
            <UInput
                class="col-sm-12"
                v-model="form.payment_suffix"
                :error="errors['payment_suffix']"
            >
                Payment Suffix
            </UInput>

        </UForm>
    </UEditDialog>
</template>

<style scoped>

</style>
