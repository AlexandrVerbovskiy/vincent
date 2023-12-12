<script setup>
import CreateLandTransportQuoteModal
    from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/Modal/CreateLandTransportQuoteModal.vue";
import ImportLandTransportQuotes
    from "@/Pages/Tabs/LogisticQuotes/LandTransportQuote/Modal/ImportLandTransportQuotes.vue";
import UDialog from "@/Components/UComponent/Dialogs/UDialog.vue";

</script>

<template>
   <UDialog
       :save-button="false"
       :modal-title="'Add New Land Transport Quote'"
       :button-title="'Add New Land Transport Quote'"
       :button-classes="'btn btn-primary hstack gap-2 align-self-center header-buttons'"
   >
       <div class="d-flex justify-space-around mb-6" style="height: 120px">
           <ImportLandTransportQuotes/>
           <CreateLandTransportQuoteModal/>
       </div>
   </UDialog>
</template>

<style scoped>

</style>
