<script setup>
import UDialogPersistent from "@/Components/UComponent/Dialogs/UDialogPersistent.vue";
import CreateShippingLineModal from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/CreateShippingLineModal.vue";
import ImportShippingLineQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/ShippingLineQuote/ImportShippingLineQuotes.vue";

</script>

<template>
   <UDialogPersistent
       :button-title="'Add New Shipping Line Quote'"
       class="h-70"
   >
       <div class="d-flex justify-space-around mb-6" style="height: 120px">
           <ImportShippingLineQuotes/>
           <CreateShippingLineModal/>
       </div>
   </UDialogPersistent>
</template>

<style scoped>

</style>
