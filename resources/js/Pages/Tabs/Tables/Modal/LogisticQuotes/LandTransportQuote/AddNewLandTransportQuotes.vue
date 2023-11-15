<script setup>
import UDialogPersistent from "@/Components/UComponent/Dialogs/UDialogPersistent.vue";
import CreateLandTransportQuoteModal
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/CreateLandTransportQuoteModal.vue";
import ImportLandTransportQuotes
    from "@/Pages/Tabs/Tables/Modal/LogisticQuotes/LandTransportQuote/ImportLandTransportQuotes.vue";

</script>

<template>
   <UDialogPersistent
       :button-title="'Add New Land Transport Quote'"
       class="h-70"
   >
       <div class="d-flex justify-space-around mb-6" style="height: 120px">
           <ImportLandTransportQuotes/>
           <CreateLandTransportQuoteModal/>
       </div>
   </UDialogPersistent>
</template>

<style scoped>

</style>
