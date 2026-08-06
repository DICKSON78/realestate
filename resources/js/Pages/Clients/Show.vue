<template>
    <div class="space-y-6">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div class="flex items-center gap-3">
                <Link href="/clients" class="page-head-back">
                    <i class="fas fa-arrow-left text-base"></i>
                </Link>
                <div class="page-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <h1 class="page-title">{{ client.first_name }} {{ client.last_name }}</h1>
                    <p class="page-subtitle flex flex-wrap items-center gap-2">
                        <span>{{ client.phone || '-' }}</span>
                        <span v-if="client.email">{{ client.email }}</span>
                        <span class="badge" :class="statusClass(client.status)">{{ client.status }}</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2.5 flex-wrap">
                <Link :href="`/clients/${client.id}/edit`" class="btn-secondary">
                    <i class="fas fa-pen"></i> Edit
                </Link>
                <button @click="showDeleteModal = true" class="btn-danger-outline">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </div>
        </div>

        <!-- Summary stats -->
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
            <div class="stat-card">
                <div class="stat-icon bg-maroon-100"><i class="fas fa-file-contract text-maroon-800"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Contracts</p><p class="mt-1 text-xl font-bold text-gray-900">{{ contracts.length }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-blue-100"><i class="fas fa-check-circle text-blue-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Active</p><p class="mt-1 text-xl font-bold text-gray-900">{{ activeContracts }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-green-100"><i class="fas fa-coins text-green-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Paid</p><p class="mt-1 text-xl font-bold text-gray-900">{{ formatMoney(totalPaid) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-red-100"><i class="fas fa-hourglass-half text-red-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Balance</p><p class="mt-1 text-xl font-bold text-gray-900">{{ formatMoney(totalBalance) }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-indigo-100"><i class="fas fa-map-marker-alt text-indigo-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Visits</p><p class="mt-1 text-xl font-bold text-gray-900">{{ client.siteVisits?.length || 0 }}</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon bg-yellow-100"><i class="fas fa-life-ring text-yellow-700"></i></div>
                <div><p class="text-sm font-medium text-gray-600">Tickets</p><p class="mt-1 text-xl font-bold text-gray-900">{{ client.tickets?.length || 0 }}</p></div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-1 space-y-6">
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-address-card text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Client Info</h3>
                            <p class="section-subtitle-text">Contact and location</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <div class="kv-row">
                            <span class="k">Full Name</span>
                            <span class="v">{{ client.first_name }} {{ client.last_name }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Phone</span>
                            <span class="v">{{ client.phone || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Email</span>
                            <span class="v">{{ client.email || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Region</span>
                            <span class="v">{{ client.region || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">City</span>
                            <span class="v">{{ client.city || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Address</span>
                            <span class="v">{{ client.address || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">National ID (NIDA)</span>
                            <span class="v">{{ client.nida_number || client.national_id || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Passport No</span>
                            <span class="v">{{ client.passport_number || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Branch</span>
                            <span class="v">{{ client.branch?.name || '-' }}</span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Status</span>
                            <span class="v"><span class="badge" :class="statusClass(client.status)">{{ client.status }}</span></span>
                        </div>
                        <div class="kv-row">
                            <span class="k">Client Since</span>
                            <span class="v">{{ formatDate(client.created_at) }}</span>
                        </div>
                        <div v-if="client.notes" class="kv-row">
                            <span class="k">Notes</span>
                            <span class="v">{{ client.notes }}</span>
                        </div>
                    </div>
                </div>

                <!-- Portal Account -->
                <div class="section-card">
                    <div class="section-card-header">
                        <div class="section-icon bg-blue-100">
                            <i class="fas fa-key text-blue-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Portal Account</h3>
                            <p class="section-subtitle-text">Login details for the client</p>
                        </div>
                    </div>
                    <div class="p-6 space-y-3">
                        <template v-if="client.user">
                            <div class="kv-row">
                                <span class="k">Login Email</span>
                                <span class="v">{{ client.user.email }}</span>
                            </div>
                            <div class="kv-row">
                                <span class="k">Account</span>
                                <span class="v"><span class="badge" :class="client.user.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'">{{ client.user.is_active ? 'Active' : 'Disabled' }}</span></span>
                            </div>
                            <div class="kv-row">
                                <span class="k">Email Verified</span>
                                <span class="v"><span class="badge" :class="client.user.email_verified_at ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700'">{{ client.user.email_verified_at ? 'Verified' : 'Not verified' }}</span></span>
                            </div>
                            <div class="kv-row">
                                <span class="k">Joined</span>
                                <span class="v">{{ formatDate(client.user.created_at) }}</span>
                            </div>
                            <div class="flex flex-col gap-2 pt-3">
                                <button @click="openResetModal" class="btn-secondary w-full justify-center">
                                    <i class="fas fa-rotate-left"></i> Reset Password
                                </button>
                                <button @click="toggleActive" class="btn-secondary w-full justify-center" :class="client.user.is_active ? 'text-red-600 border-red-200 hover:bg-red-50' : 'text-green-700 border-green-200 hover:bg-green-50'">
                                    <i class="fas" :class="client.user.is_active ? 'fa-ban' : 'fa-play'"></i>
                                    {{ client.user.is_active ? 'Disable Account' : 'Enable Account' }}
                                </button>
                            </div>
                        </template>
                        <template v-else>
                            <div class="text-sm text-gray-500 leading-relaxed">
                                This client has no portal login yet. Create an account so they can access the client portal.
                            </div>
                            <button @click="openCreateModal" class="btn-primary w-full justify-center">
                                <i class="fas fa-user-plus"></i> Create Portal Account
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <!-- Contracts -->
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-maroon-100">
                            <i class="fas fa-file-contract text-maroon-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Contracts</h3>
                            <p class="section-subtitle-text">All contracts and plots for this client</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ contracts.length }} contracts</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Contract #</th>
                                    <th>Plots</th>
                                    <th class="re-th-right">Total</th>
                                    <th class="re-th-right">Paid</th>
                                    <th class="re-th-right">Balance</th>
                                    <th>Status</th>
                                    <th class="re-th-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="c in contracts" :key="c.id">
                                    <td class="re-td-bold">{{ c.contract_number }}</td>
                                    <td class="re-td-muted max-w-[220px]">
                                        <span class="block truncate">{{ plotLabel(c) }}</span>
                                        <span v-if="c.payments?.length" class="text-[11px] text-gray-400">{{ c.payments.length }} payment(s)</span>
                                    </td>
                                    <td class="re-td-price">{{ formatMoney(c.total_amount) }}</td>
                                    <td class="re-td-price text-green-700">{{ formatMoney(contractPaid(c)) }}</td>
                                    <td class="re-td-price text-red-700">{{ formatMoney(contractBalance(c)) }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(c.status)">{{ c.status }}</span></td>
                                    <td class="py-4 px-5 text-right">
                                        <div class="flex items-center justify-end gap-1">
                                            <Link :href="`/contracts/${c.id}`" class="btn-icon-blue" title="View contract"><i class="fas fa-eye text-sm"></i></Link>
                                            <button @click="selectedContract = c" class="btn-icon-green" title="View payments"><i class="fas fa-money-bill-wave text-sm"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <tr v-if="!contracts.length">
                                    <td colspan="7" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-file-contract"></i></div>
                                            <h3>No Contracts</h3>
                                            <p>This client has no contracts yet.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Payments -->
                <div class="re-table-wrap" v-if="allPayments.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-green-100">
                            <i class="fas fa-money-bill-wave text-green-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Payments</h3>
                            <p class="section-subtitle-text">All payments across this client's contracts</p>
                        </div>
                        <span class="ml-auto text-sm bg-gray-100 px-3 py-1 rounded-full text-gray-600">{{ formatMoney(totalPaid) }} paid</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Contract</th>
                                    <th>Method</th>
                                    <th class="re-th-right">Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="p in allPayments" :key="p.id">
                                    <td class="re-td-bold">{{ p.reference_number || '—' }}</td>
                                    <td class="re-td-muted">{{ contractNumberFor(p.contract_id) }}</td>
                                    <td class="re-td-muted">{{ p.payment_method }}</td>
                                    <td class="re-td-price">{{ formatMoney(p.amount) }}</td>
                                    <td class="re-td-muted">{{ formatDate(p.payment_date || p.created_at) }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(p.status)">{{ p.status }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Reservations -->
                <div class="re-table-wrap" v-if="client.reservations?.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-purple-100">
                            <i class="fas fa-calendar-check text-purple-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Reservations</h3>
                            <p class="section-subtitle-text">Reserved properties</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Reservation #</th>
                                    <th>Property</th>
                                    <th class="re-th-right">Fee</th>
                                    <th>Expires</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="r in client.reservations" :key="r.id">
                                    <td class="re-td-bold">{{ r.reservation_number || r.id }}</td>
                                    <td class="re-td-muted">{{ r.property?.name || '-' }}</td>
                                    <td class="re-td-price">{{ formatMoney(r.reservation_fee) }}</td>
                                    <td class="re-td-muted">{{ formatDate(r.expires_at) }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(r.status)">{{ r.status }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Site Visits -->
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-indigo-100">
                            <i class="fas fa-map-marker-alt text-indigo-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Site Visits</h3>
                            <p class="section-subtitle-text">Visits booked for this client</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Assigned</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="v in client.siteVisits || []" :key="v.id">
                                    <td class="re-td-bold">{{ v.property?.name || '-' }}</td>
                                    <td class="re-td-muted">{{ formatDate(v.scheduled_date) }}</td>
                                    <td class="re-td-muted">{{ v.scheduled_time || '-' }}</td>
                                    <td class="re-td-muted">{{ v.assignedOfficer?.name || '-' }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(v.status)">{{ v.status }}</span></td>
                                </tr>
                                <tr v-if="!client.siteVisits?.length">
                                    <td colspan="5" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-map-marker-alt"></i></div>
                                            <h3>No Site Visits</h3>
                                            <p>This client has no site visits.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Support Tickets -->
                <div class="re-table-wrap">
                    <div class="section-card-header">
                        <div class="section-icon bg-yellow-100">
                            <i class="fas fa-life-ring text-yellow-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Support Tickets</h3>
                            <p class="section-subtitle-text">Support conversations</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th>Priority</th>
                                    <th>Status</th>
                                    <th>Last Reply</th>
                                    <th>Created</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="t in client.tickets || []" :key="t.id">
                                    <td class="re-td-bold">{{ t.subject }}</td>
                                    <td class="re-td-muted">{{ t.priority }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(t.status)">{{ t.status }}</span></td>
                                    <td class="re-td-muted">{{ t.replies?.length ? t.replies[t.replies.length - 1].created_at : '-' }}</td>
                                    <td class="re-td-muted">{{ formatDate(t.created_at) }}</td>
                                </tr>
                                <tr v-if="!client.tickets?.length">
                                    <td colspan="5" class="re-table-empty">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="fas fa-life-ring"></i></div>
                                            <h3>No Tickets</h3>
                                            <p>This client has no support tickets.</p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Inquiries -->
                <div class="re-table-wrap" v-if="client.inquiries?.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-teal-100">
                            <i class="fas fa-envelope text-teal-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Inquiries</h3>
                            <p class="section-subtitle-text">Messages submitted by this client</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th>Message</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="i in client.inquiries" :key="i.id">
                                    <td class="re-td-bold">{{ i.property_id || 'General' }}</td>
                                    <td class="re-td-muted max-w-[280px]"><span class="block truncate">{{ i.message }}</span></td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(i.status)">{{ i.status }}</span></td>
                                    <td class="re-td-muted">{{ formatDate(i.created_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Documents -->
                <div class="re-table-wrap" v-if="client.documents?.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-gray-100">
                            <i class="fas fa-folder-open text-gray-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Documents</h3>
                            <p class="section-subtitle-text">Files attached to this client</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Notes</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="d in client.documents" :key="d.id">
                                    <td class="re-td-bold"><a :href="`/storage/${d.path}`" target="_blank" class="text-maroon-700 hover:underline"><i class="fas fa-file mr-1"></i>{{ d.name }}</a></td>
                                    <td class="re-td-muted">{{ d.type }}</td>
                                    <td class="re-td-muted">{{ d.notes || '-' }}</td>
                                    <td class="re-td-muted">{{ formatDate(d.created_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Offers -->
                <div class="re-table-wrap" v-if="client.offers?.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-orange-100">
                            <i class="fas fa-hand-holding-usd text-orange-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Offers</h3>
                            <p class="section-subtitle-text">Purchase offers made by this client</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th class="re-th-right">Offered</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="o in client.offers" :key="o.id">
                                    <td class="re-td-bold">{{ o.property?.name || '-' }}</td>
                                    <td class="re-td-price">{{ formatMoney(o.offered_price) }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(o.status)">{{ o.status }}</span></td>
                                    <td class="re-td-muted">{{ formatDate(o.created_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Saved Properties -->
                <div class="re-table-wrap" v-if="client.savedProperties?.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-pink-100">
                            <i class="fas fa-heart text-pink-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Saved Properties</h3>
                            <p class="section-subtitle-text">Properties this client saved on the portal</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Property</th>
                                    <th class="re-th-right">Price</th>
                                    <th>Saved</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="s in client.savedProperties" :key="s.id">
                                    <td class="re-td-bold">{{ s.property?.name || '-' }}</td>
                                    <td class="re-td-price">{{ formatMoney(s.property?.price) }}</td>
                                    <td class="re-td-muted">{{ formatDate(s.created_at) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Route Bookings -->
                <div class="re-table-wrap" v-if="client.routeBookings?.length">
                    <div class="section-card-header">
                        <div class="section-icon bg-cyan-100">
                            <i class="fas fa-bus text-cyan-800"></i>
                        </div>
                        <div>
                            <h3 class="section-title-text">Visit Route Bookings</h3>
                            <p class="section-subtitle-text">Event / site-tour bookings</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="re-table">
                            <thead>
                                <tr>
                                    <th>Ticket</th>
                                    <th>Route</th>
                                    <th>Property</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <tr v-for="b in client.routeBookings" :key="b.id">
                                    <td class="re-td-bold">{{ b.ticket_number }}</td>
                                    <td class="re-td-muted">{{ b.visitRoute?.title || '-' }}</td>
                                    <td class="re-td-muted">{{ b.visitRoute?.property?.name || '-' }}</td>
                                    <td class="py-4 px-5"><span class="badge" :class="statusClass(b.status)">{{ b.status }}</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

        </div>
        </div>

        <!-- Payments detail modal -->
        <AppModal :show="!!selectedContract" title="Contract Payments" :subtitle="selectedContract?.contract_number" icon="money-bill-wave" iconBg="bg-green-100" iconColor="text-green-600" @close="selectedContract = null">
            <div v-if="selectedContract">
                <p v-if="!selectedContract.payments?.length" class="text-sm text-gray-500">No payments recorded for this contract.</p>
                <table v-else class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-gray-500 border-b border-gray-100">
                            <th class="py-2">Reference</th>
                            <th class="py-2">Method</th>
                            <th class="py-2 text-right">Amount</th>
                            <th class="py-2">Date</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <tr v-for="p in selectedContract.payments" :key="p.id">
                            <td class="py-2 font-semibold">{{ p.reference_number || '—' }}</td>
                            <td class="py-2 text-gray-500">{{ p.payment_method }}</td>
                            <td class="py-2 font-semibold text-right">{{ formatMoney(p.amount) }}</td>
                            <td class="py-2 text-gray-500">{{ formatDate(p.payment_date || p.created_at) }}</td>
                            <td class="py-2"><span class="badge" :class="statusClass(p.status)">{{ p.status }}</span></td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-4 flex items-center justify-between bg-gray-50 rounded-lg px-4 py-3">
                    <span class="text-sm text-gray-600">Total paid</span>
                    <span class="text-lg font-bold text-green-700">{{ formatMoney(contractPaid(selectedContract)) }}</span>
                </div>
            </div>
        </AppModal>

        <!-- Reset password modal -->
        <AppModal :show="showResetModal" title="Reset Password" subtitle="Set a new password for this client's portal account" icon="key" iconBg="bg-blue-100" iconColor="text-blue-600" @close="closeResetModal">
            <p class="text-sm text-gray-700 mb-4">The client will use this password to log in at <strong>{{ client.user?.email }}</strong>. Share it with them securely.</p>
            <form @submit.prevent="resetPassword">
                <div class="space-y-4">
                    <div>
                        <label class="form-label">New Password</label>
                        <input v-model="resetForm.password" type="password" minlength="8" required class="form-input" placeholder="At least 8 characters" />
                    </div>
                    <div>
                        <label class="form-label">Confirm Password</label>
                        <input v-model="resetForm.password_confirmation" type="password" minlength="8" required class="form-input" placeholder="Repeat the password" />
                    </div>
                    <p v-if="resetError" class="text-sm text-red-600">{{ resetError }}</p>
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="closeResetModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 text-sm font-medium flex items-center gap-2" :disabled="resetting">
                            <i class="fas fa-spinner fa-spin" v-if="resetting"></i>
                            <i class="fas fa-rotate-left" v-else></i> {{ resetting ? 'Saving...' : 'Save New Password' }}
                        </button>
                    </div>
                </div>
            </form>
        </AppModal>

        <!-- Create portal account modal -->
        <AppModal :show="showCreateModal" title="Create Portal Account" subtitle="Give this client access to the client portal" icon="user-plus" iconBg="bg-green-100" iconColor="text-green-600" @close="closeCreateModal">
            <form @submit.prevent="createAccount">
                <div class="space-y-4">
                    <div>
                        <label class="form-label">Login Email</label>
                        <input v-model="createForm.email" type="email" required class="form-input" placeholder="client@example.com" />
                    </div>
                    <div>
                        <label class="form-label">Password</label>
                        <input v-model="createForm.password" type="password" minlength="8" required class="form-input" placeholder="At least 8 characters" />
                    </div>
                    <p v-if="createError" class="text-sm text-red-600">{{ createError }}</p>
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="closeCreateModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-maroon-800 text-white rounded-lg hover:bg-maroon-700 text-sm font-medium flex items-center gap-2" :disabled="creating">
                            <i class="fas fa-spinner fa-spin" v-if="creating"></i>
                            <i class="fas fa-user-plus" v-else></i> {{ creating ? 'Creating...' : 'Create Account' }}
                        </button>
                    </div>
                </div>
            </form>
        </AppModal>

        <AppModal :show="showDeleteModal" title="Delete Client" subtitle="Are you sure you want to delete this client? This action cannot be undone." icon="trash" iconBg="bg-red-100" iconColor="text-red-600" @close="showDeleteModal = false">
            <p class="text-sm text-gray-700">You are about to delete <strong>{{ client.first_name }} {{ client.last_name }}</strong>. All associated data will be permanently removed.</p>
            <template #footer>
                <button @click="showDeleteModal = false" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 text-sm font-medium">Cancel</button>
                <button @click="destroy" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2" :disabled="deleting">
                    <i class="fas fa-spinner fa-spin" v-if="deleting"></i>
                    <i class="fas fa-trash" v-else></i> {{ deleting ? 'Deleting...' : 'Delete' }}
                </button>
            </template>
        </AppModal>
    </div>
</template>

<script setup>
import { computed, reactive, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { formatMoney, formatDate, statusClass } from '../../helpers.js';
import AppModal from '../../Components/AppModal.vue';

const props = defineProps({ client: Object });

const contracts = computed(() => props.client.contracts || []);

const activeContracts = computed(() => contracts.value.filter(c => c.status === 'active').length);

const allPayments = computed(() => contracts.value.flatMap(c => (c.payments || []).map(p => ({ ...p, contract_id: c.id }))));

const totalPaid = computed(() => allPayments.value.filter(p => p.status === 'verified').reduce((s, p) => s + Number(p.amount), 0));

const totalContractValue = computed(() => contracts.value.reduce((s, c) => s + Number(c.total_amount || 0), 0));

const totalBalance = computed(() => totalContractValue.value - totalPaid.value);

function contractPaid(c) {
    return (c.payments || []).filter(p => p.status === 'verified').reduce((s, p) => s + Number(p.amount), 0);
}

function contractBalance(c) {
    return Math.max(0, Number(c.total_amount || 0) - contractPaid(c));
}

function contractNumberFor(id) {
    const c = contracts.value.find(x => x.id === id);
    return c?.contract_number || '-';
}

function plotLabel(c) {
    if (c.plots?.length) {
        const names = c.plots.map(p => p.plot_number || p.name).filter(Boolean);
        if (names.length) return names.join(', ');
    }
    return c.property?.name || '-';
}

// --- modals & actions ---
const showDeleteModal = ref(false);
const deleting = ref(false);

const selectedContract = ref(null);

const showResetModal = ref(false);
const resetting = ref(false);
const resetError = ref('');
const resetForm = reactive({ password: '', password_confirmation: '' });

const showCreateModal = ref(false);
const creating = ref(false);
const createError = ref('');
const createForm = reactive({ email: '', password: '' });

function openResetModal() {
    resetForm.password = '';
    resetForm.password_confirmation = '';
    resetError.value = '';
    showResetModal.value = true;
}
function closeResetModal() { showResetModal.value = false; }

function resetPassword() {
    if (resetForm.password !== resetForm.password_confirmation) {
        resetError.value = 'Passwords do not match.';
        return;
    }
    resetting.value = true;
    router.post(`/clients/${props.client.id}/reset-password`, {
        password: resetForm.password,
        password_confirmation: resetForm.password_confirmation,
    }, {
        onSuccess: () => { showResetModal.value = false; resetting.value = false; },
        onError: () => { resetting.value = false; },
    });
}

function openCreateModal() {
    createForm.email = props.client.email || '';
    createForm.password = '';
    createError.value = '';
    showCreateModal.value = true;
}
function closeCreateModal() { showCreateModal.value = false; }

function createAccount() {
    creating.value = true;
    router.post(`/clients/${props.client.id}/portal-account`, {
        email: createForm.email,
        password: createForm.password,
    }, {
        onSuccess: () => { showCreateModal.value = false; creating.value = false; },
        onError: (errors) => {
            creating.value = false;
            createError.value = Object.values(errors || {}).flat().join(', ');
        },
    });
}

function toggleActive() {
    router.post(`/clients/${props.client.id}/toggle-active`);
}

function destroy() {
    deleting.value = true;
    router.delete(`/clients/${props.client.id}`, {
        onFinish: () => { deleting.value = false; },
    });
}
</script>
