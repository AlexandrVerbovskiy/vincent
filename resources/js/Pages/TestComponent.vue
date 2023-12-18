<script setup>

import {ref} from "vue";
import OperationButton from "@/Components/Table/Buttons/OperationButton.vue";
import DocumentSnippetInput from "@/Components/Table/Snippets/Document/DocumentSnippetInput.vue";

const button = ref({
    title: 'Add New Sale Order',
    headerModal:'Add New Sale Order',
    class:'btn btn-primary hstack gap-2 align-self-center header-buttons',
});
const dialog = ref(false);

</script>

<template>
     <div style="min-height: 500px;background-color: #0dcaf0">
         <v-menu
             location="start"
         >
             <template v-slot:activator="{ props }">
                <span
                    style="font-size: 24px;"
                    class="mdi mdi-dots-vertical hover-item"
                    v-bind="props"
                ></span>
             </template>

             <v-list>
                 <v-list-item>
                     <div class="operation-item-container">
                         <v-dialog
                             v-model="dialog"
                             persistent
                             width="80%"
                         >
                             <template v-slot:activator="{ props }">
                                 <span
                                     style="font-size: 24px;"
                                     class="mdi mdi-dots-vertical hover-item"
                                     v-bind="props"
                                 ></span>
                             </template>

                             <form @submit.prevent>
                                 <v-card>
                                     <div class="modal-create-user">
                                         <h1> 1</h1>
                                         <v-btn
                                             style="font-size: 35px"
                                             class="mdi mdi-close"
                                             variant="text"
                                             @click.prevent="dialog = false"
                                         ></v-btn>
                                     </div>

                                     <v-card-text class="edit-modal-body">
                                         <!-- Documents -->
                                         <h3> Documents </h3>

                                         <div class="btn-group">
                                             <button
                                                 type="button"
                                                 style="height: 36px"
                                                 class="btn btn-secondary create-input-btn"
                                                 data-bs-toggle="dropdown"
                                                 aria-expanded="false"
                                             >
                                                 <i class="mdi mdi-plus"></i>
                                             </button>
                                             <ul class="dropdown-menu dropdown-menu-end">
                                                 <li><button class="dropdown-item" type="button">Action</button></li>
                                                 <li><button class="dropdown-item" type="button">Another action</button></li>
                                                 <li><button class="dropdown-item" type="button">Something else here</button></li>
                                             </ul>
                                         </div>
                                     </v-card-text>
                                 </v-card>
                             </form>
                         </v-dialog>
                     </div>
                 </v-list-item>
             </v-list>
         </v-menu>
     </div>
</template>

<style scoped>
body{
    min-height: 500px !important;
}
</style>
