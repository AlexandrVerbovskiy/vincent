<script setup>
import CreateShippingLineModal from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/CreateShippingLineModal.vue";
import ImportShippingLineQuotes
    from "@/Pages/Tabs/LogisticQuotes/ShippingLineQuote/Modal/ImportShippingLineQuotes.vue";
import UDialog from "@/Components/UComponent/Dialogs/UDialog.vue";

</script>

<template>
   <UDialog
       :save-button="false"
       modal-title="Add New Shipping Line Quote"
       button-title="Add New Shipping Line Quote"
       button-classes="btn btn-primary hstack gap-2 align-self-center header-buttons"
       class="h-70"
   >
       <div class="d-flex justify-space-around mb-6" style="height: 120px">
           <ImportShippingLineQuotes/>
           <CreateShippingLineModal/>
       </div>
   </UDialog>
</template>

<style scoped>

</style>
