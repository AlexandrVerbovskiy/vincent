<script setup>
import {onMounted, ref, watch} from 'vue';
import UEditDialog from "@/Components/UComponent/UEditDialog.vue";
import UInput from "@/Components/UComponent/Form/UInput.vue";
import UForm from "@/Components/UComponent/Form/UForm.vue";
import {useForm} from "@inertiajs/vue3";
import PaymentTypeSnippetInput from "@/Components/Table/Snippets/PaymentType/PaymentTypeSnippetInput.vue";
import useModels from "@/Components/composables/models/models.js";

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
    payment_type_id: null,
    payment_suffix: 'at sight',
});

const paymentType = ref(null);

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
        form.payment_type_id = props.item.payment_type_id;
        form.payment_suffix = props.item.payment_suffix;

        paymentType.value = props.item.payment_type;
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

    if (paymentType.value){
        form.name = `${filteredPayments} ${paymentType.value.name} ${form.payment_suffix}`;
        form.payment_type_id = paymentType.value.id;
    }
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

watch([form, nextPayments,paymentType], () => {
    updateSlugName();
    updateNextPayments();
}, {deep: true});

onMounted(() => {
    getModels([
        'PaymentType',
    ]);
})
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
                v-model:error="errors['name']"
                readonly
            >
                Preview
            </UInput>

            <!-- Payment Type -->
            <PaymentTypeSnippetInput
                class="col-sm-12"
                label="Payment Type"
                v-model="paymentType"
                :items="models.payment_types"
                v-model:error="errors['payment_type_id']"
            />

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
                v-if="form.payment_type === 'TT'"
                class="col-sm-12"
                type="number"
                v-model="form.deposit"
                v-model:error="errors['deposit']"
            >
                Deposit (%)
            </UInput>

            <!-- Next Payments -->
            <!--            <div>-->
            <!--                <UMultipleInput-->
            <!--                    v-for="( value, key ) in nextPayments"-->
            <!--                    :label="`Next Payment ` + (key + 1)"-->
            <!--                >-->
            <!--                    <UInput-->
            <!--                        class="multi-input-first col-sm"-->
            <!--                        without-label-->
            <!--                        type="number"-->
            <!--                        v-model="nextPayments[key]"-->
            <!--                    />-->
            <!--                    <button-->
            <!--                        @click.prevent="resetNextPayment(key)"-->
            <!--                        type="button"-->
            <!--                        style="height: 36px"-->
            <!--                        class="btn btn-danger create-input-btn d-flex align-center"-->
            <!--                    >-->
            <!--                        <i class="mdi mdi-delete-forever-outline" style="font-size: 17px"></i>-->
            <!--                    </button>-->
            <!--                </UMultipleInput>-->
            <!--            </div>-->

            <!-- Balance -->
            <UInput
                class="col-sm-12"
                type="number"
                v-model="form.balance"
                v-model:error="errors['balance']"
            >
                Balance (%)
            </UInput>

            <!-- Payment Suffix -->
            <UInput
                class="col-sm-12"
                v-model="form.payment_suffix"
                v-model:error="errors['payment_suffix']"
            >
                Payment Suffix
            </UInput>

        </UForm>
    </UEditDialog>
</template>

<style scoped>

</style>
