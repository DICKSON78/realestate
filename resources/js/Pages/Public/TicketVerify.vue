<template>
    <div class="min-h-screen bg-[#1a0a0a] relative overflow-hidden flex items-center justify-center p-4">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[600px] h-[300px] bg-gold-500/10 rounded-full blur-[120px]"></div>

        <div class="max-w-md w-full relative z-10">
            <div class="text-center mb-8">
                <div class="inline-flex items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-maroon-800 border-2 border-gold-500 flex items-center justify-center">
                        <i class="fas fa-house text-gold-500 text-sm"></i>
                    </div>
                    <span class="text-white font-extrabold text-2xl tracking-tight">REMS</span>
                </div>
            </div>

            <div v-if="valid" class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 text-center">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4"
                    :class="booking.is_expired ? 'bg-orange-100' : 'bg-green-100'">
                    <i :class="booking.is_expired ? 'fas fa-clock text-orange-600' : 'fas fa-check-circle text-green-600'" class="text-3xl"></i>
                </div>
                <p class="eyebrow-maroon mb-2">TOUR BOOKING</p>
                <h1 class="text-2xl font-extrabold text-gray-900 mb-1" :class="booking.is_expired ? 'text-orange-700' : ''">
                    {{ booking.is_expired ? 'Expired Ticket' : 'Valid Ticket' }}
                </h1>
                <p class="text-sm text-gray-500 mb-4">Ticket #{{ booking.ticket_number }}</p>

                <div class="rounded-xl p-3 mb-5" :class="booking.is_expired ? 'bg-orange-50' : 'bg-green-50'">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider"
                        :class="booking.is_expired ? 'bg-orange-100 text-orange-700' : 'bg-green-100 text-green-700'">{{ booking.status }}</span>
                </div>

                <div class="space-y-2 text-left text-sm">
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500">Client</span>
                        <span class="font-medium text-gray-900">{{ booking.client_name }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500">Email</span>
                        <span class="text-gray-900">{{ booking.client_email }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500">Phone</span>
                        <span class="text-gray-900">{{ booking.client_phone }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500">Route</span>
                        <span class="font-medium text-gray-900">{{ booking.route_title }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500">Property</span>
                        <span class="text-gray-900">{{ booking.property_name }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500">Date</span>
                        <span class="text-gray-900">{{ booking.scheduled_date }}</span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500">Time</span>
                        <span class="text-gray-900">{{ booking.scheduled_time }}</span>
                    </div>
                    <div class="flex justify-between py-1.5">
                        <span class="text-gray-500">Pickup</span>
                        <span class="text-gray-900">{{ booking.pickup_point }} @ {{ booking.pickup_time }}</span>
                    </div>
                </div>
            </div>

            <div v-else class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 text-center">
                <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-times-circle text-3xl text-red-600"></i>
                </div>
                <p class="eyebrow-maroon mb-2">TICKET CHECK</p>
                <h1 class="text-2xl font-extrabold text-gray-900 mb-1">Invalid Ticket</h1>
                <p class="text-sm text-gray-500">{{ message }}</p>
            </div>
        </div>
    </div>
</template>

<script setup>
defineProps({
    valid: Boolean,
    booking: Object,
    message: String,
});
</script>
