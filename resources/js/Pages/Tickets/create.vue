<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    subject: '',
    description: '',
    category: '',
    priority: 'Low',
});

const submit = () => {
    form.post(route('tickets.store')); 
};
</script>

<template>
    <form @submit.prevent="submit" class="p-6 bg-white shadow-md rounded">
        <!-- Subject Input -->
        <input 
            v-model="form.subject" 
            placeholder="Subject" 
            class="border p-2 w-full mb-4" 
        />
        
        <!-- Description Input -->
        <textarea 
            v-model="form.description" 
            placeholder="Description" 
            class="border p-2 w-full mb-4"
        ></textarea>
        
        <!-- Submit Button -->
        <button 
            type="submit" 
            class="bg-blue-600 text-white p-2 rounded"
        >
            Submit Ticket
        </button>
    </form>
</template>