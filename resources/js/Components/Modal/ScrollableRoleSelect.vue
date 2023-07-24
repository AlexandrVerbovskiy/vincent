<script setup>
import {ref, onMounted, defineProps, inject} from 'vue';
import {useForm} from "@inertiajs/vue3";
const loadFromServer = inject("loadFromServer");

const props = defineProps({
    roles: {
        type: Object,
    },
    user_role: {
        type: Object,
    },
    user_id: {
        type: Number,
    }
});

let role = ref('');
let dialog = ref(false);

function selectRole(id) {
    form.role_id = id;
}

const form = useForm({
    role_id: '',
});

function roleUpdate() {
    let id = props.user_id
    dialog.value = false
    form.put(route('user.role.update', {id}),{
        onSuccess: () => {
            loadFromServer();
        }
    });
}

onMounted(() => {
    if (props.user_role){
        role.value = props.user_role.id;
    }else {
        role.value = null;
    }
});
</script>

<template>
    <v-row justify="center">
        <v-dialog
            v-model="dialog"
            scrollable
            width="auto"
        >
            <template v-slot:activator="{ props }">
                <button
                    class="mdi mdi-text-box-edit-outline"
                    style="font-size: 22px"
                    v-bind="props"
                ></button>
            </template>
            <v-card>
                <v-card-title>Select Role</v-card-title>
                <v-divider></v-divider>
                <v-card-text style="height: 300px;">
                    <v-radio-group
                        v-if="role"
                        v-model="role"
                        column
                    >
                        <v-radio v-for="role in roles"
                                 @click="selectRole(role.id)"
                                 :label="role.title"
                                 :value="role.id"
                        />
                    </v-radio-group>

                    <v-radio-group
                        v-else
                        v-model="role"
                        column
                    >
                        <v-radio v-for="role in roles"
                                 @click="selectRole(role.id)"
                                 :label="role.title"
                                 :value="role.id"
                        />
                    </v-radio-group>
                </v-card-text>
                <v-divider></v-divider>
                <v-card-actions>
                    <v-btn
                        color="blue-darken-1"
                        variant="text"
                        @click="dialog = false"
                    >
                        Close
                    </v-btn>
                    <v-btn
                        color="blue-darken-1"
                        variant="text"
                        @click="roleUpdate()"
                    >
                        Save
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<style scoped>

</style>
