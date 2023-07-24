<script setup>
import {inject, onMounted, ref, watch, watchEffect} from 'vue';
import InputError from "@/Components/InputError.vue";
import {Link, useForm, usePage} from "@inertiajs/vue3";
import UModalForm from "@/Components/Modal/Form/UModalForm.vue";

const loadFromServer = inject("loadFromServer");

const props = defineProps({
    status: {
        type: String,
    },
    countries: {
        type: Object,
        required: true,
    },
    item: {
        type: Object,
        required: true,
    }
});
const cities = ref([]);

const form = useForm({
    code: props.item.code,
    name: props.item.name,
    city_id: props.item.city_id,
    country_id: props.item.country_id,
    street: props.item.street_name,
    email: props.item.email,
    phone: props.item.phone,
    fax: props.item.fax,
    other_information: props.item.other_information,
    sales_term: props.item.sales_term,
    internal_note: props.item.internal_note,
});

</script>

<template>
   <UModalForm :form="form" :item="item" :countries="countries">
       <div class="col-sm-2">
           <input v-model="form.code" type="text" class="form-control" placeholder="Code"
                  aria-label="Code" autofocus="">
           <InputError class="mt-2" :message="form.errors.code"/>
       </div>
       <div class="col-sm-4">
           <input v-model="form.name" type="text" class="form-control" placeholder="Name"
                  aria-label="Name">
           <InputError class="mt-2" :message="form.errors.name"/>
       </div>
       <div class="col-sm-6">
           <input v-model="form.email" type="email" class="form-control" placeholder="Email"
                  aria-label="Email">
           <InputError class="mt-2" :message="form.errors.email"/>
       </div>

       <div class="col-sm-4">
           <v-autocomplete
               class="nifty-autocomplete"
               v-model="form.country_id"
               label="Country"
               :items="props.countries"
               item-title="name"
               item-value="id"
               variant="outlined"
               hide-details
               hide-selected
           ></v-autocomplete>
           <InputError class="mt-2" :message="form.errors.country_id"/>
       </div>
       <div class="col-sm-4">
           <v-autocomplete
               class="nifty-autocomplete"
               v-model="form.city_name"
               label="City"
               :items="cities"
               item-title="name"
               item-value="id"
               variant="outlined"
               hide-details
               hide-selected
           ></v-autocomplete>
           <InputError class="mt-2" :message="form.errors.city_id"/>
       </div>
       <div class="col-sm-4">
           <input v-model="form.street" type="text" class="form-control" placeholder="Street"
                  aria-label="Street">
           <InputError class="mt-2" :message="form.errors.street"/>
       </div>

       <div class="col-sm-3">
           <input v-model="form.phone" type="tel" class="form-control" placeholder="Phone"
                  aria-label="Phone">
           <InputError class="mt-2" :message="form.errors.phone"/>
       </div>

       <div class="col-sm-3">
           <input v-model="form.fax" type="text" class="form-control" placeholder="Fax"
                  aria-label="Fax">
           <InputError class="mt-2" :message="form.errors.fax"/>
       </div>

       <div class="col-sm-3">
           <input v-model="form.sales_term" type="text" class="form-control" placeholder="Sales term"
                  aria-label="Sales term">
           <InputError class="mt-2" :message="form.errors.sales_term"/>
       </div>

       <div class="col-sm-3">
           <input v-model="form.other_information" type="text" class="form-control"
                  placeholder="Other Information"
                  aria-label="Other Information">
           <InputError class="mt-2" :message="form.errors.other_information"/>
       </div>

       <div class="col-sm-3">
           <input v-model="form.internal_note" type="text" class="form-control"
                  placeholder="Internal Note"
                  aria-label="Internal Note">
           <InputError class="mt-2" :message="form.errors.internal_note"/>
       </div>
   </UModalForm>
</template>

<style scoped>

</style>
