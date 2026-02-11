<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    job_title: '',
    company_name: '',
    description: '',
    location: '',
});

const submit = () => {
    form.post(route('jobs.store'));
};
</script>

<template>
    <div class="p-6 bg-white border-b border-gray-200">
        <form @submit.prevent="submit">
            <div class="mt-4">
                <label>Job Title</label>
                <input v-model="form.job_title" type="text" class="w-full rounded-md border-gray-300" required />
            </div>

            <div class="mt-4">
                <label>Company</label>
                <input v-model="form.company_name" type="text" class="w-full rounded-md border-gray-300" required />
            </div>

            <button type="submit" :disabled="form.processing" class="mt-4 px-4 py-2 bg-blue-600 text-white rounded">
                Post Job
            </button>
        </form>
    </div>
</template>
