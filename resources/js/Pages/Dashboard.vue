<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { usePage, Link, Head } from '@inertiajs/vue3';

// Receive the 'jobs' from the Controller
const props = defineProps({
    jobs: Array
});

// Access the logged-in user info
const user = usePage().props.auth.user;
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <div v-if="$page.props.flash.message" class="p-4 mb-4 text-sm text-green-700 bg-green-100 rounded-lg shadow-sm">
                    {{ $page.props.flash.message }}
                </div>

                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-indigo-500">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">User Profile</h3>
                    <p class="text-gray-600"><strong>Name:</strong> {{ user.name }}</p>
                    <p class="text-gray-600"><strong>Email:</strong> {{ user.email }}</p>
                </div>

                <div class="bg-white overflow-hidden shadow sm:rounded-lg p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Job Listings</h3>

                        <Link
                            :href="route('jobs.create')"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition ease-in-out duration-150"
                        >
                            + Post a Job
                        </Link>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 border">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Company</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <tr v-for="job in jobs" :key="job.id" class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ job.job_title }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ job.company }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ job.location }}</td>
                                </tr>
                                <tr v-if="jobs.length === 0">
                                    <td colspan="3" class="px-6 py-10 text-center text-gray-500 italic">
                                        No job postings found. Click "Post a Job" to add one!
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>
