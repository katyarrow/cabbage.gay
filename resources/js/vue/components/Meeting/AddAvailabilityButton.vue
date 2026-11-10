<script setup>
import { ref } from 'vue';
import constants from '#root/constants';

const props = defineProps({
    mode: String,
    buttonClass: String,
});

const emit = defineEmits([
    'addClick',
    'cancelClick',
]);

const addAvailabilityButtonClass = ref('');

const doAddAvailabilityShake = () => {
    addAvailabilityButtonClass.value = 'animate-shake-once';
    setTimeout(() => {
        addAvailabilityButtonClass.value = '';
    }, 500);
}

defineExpose({
    doAddAvailabilityShake
});

</script>

<template>
    <VButton
        v-if="mode == constants.MEETING_MODE_SHOW"
        size="sm"
        @click="emit('addClick');"
        dusk="add-availability-btn"
        :class="[addAvailabilityButtonClass, props.buttonClass]"
    >
        Add&nbsp;Availability
    </VButton>
    <VButton
        v-if="mode == constants.MEETING_MODE_ADD"
        size="sm"
        @click="emit('cancelClick');"
        color="danger"
        dusk="cancel-adding-availability-btn"
        :class="[props.buttonClass]"
    >
        Cancel
    </VButton>
</template>