<template>
    <div class="scroll main-menu menu-fixed menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
        <div class="navbar-header mb-1">
            <ul class="nav navbar-nav flex-row">
                <li class="nav-item mr-auto">
                    <div class="brand-logo mt-1">
                        <inertia-link href="#">
                            <img alt="Careox" class="logo" src="/img/logo.png" style="width: 190px"/>
                        </inertia-link>
                    </div>
                </li>
                <li class="nav-item nav-toggle">
                    <a class="nav-link modern-nav-toggle pr-0" data-toggle="collapse">
                        <i class=" bx bx-x d-block d-xl-none font-medium-4 primary toggle-icon"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="shadow-bottom"></div>
        <div class="main-menu-contentry">
            <div class="shadow-bottom"></div>
            <div class="main-menu-contentry">
                <div>
                    <ul class="navigation bg-custom-dark"
                        data-icon-style="lines"
                        data-menu="menu-navigation">
                        <li :class="currentRoute == 'dashboard.index' ?'active nav-item':'nav-item'">
                            <inertia-link :href="route('dashboard.index')">
                                <i class="bx bxs-dashboard"></i>
                                <span class="menu-title" data-i18n="Dashboard">Dashboard</span>
                            </inertia-link>
                        </li>
                    </ul>
                    <ul class="navigation bg-custom-dark" data-icon-style="lines" data-menu="menu-navigation">

                        <li v-if="hasPermission('employees.index') || hasPermission('attendence.create') || hasPermission('attendence.show') || hasPermission('purchase-orders.index') ||hasPermission('invoices.index') || hasPermission('shipments.index') || hasPermission('stock-logs.create') || hasPermission('payments.index') || hasPermission('deals.index') || hasPermission('customers.index') || hasPermission('reviews.index') || hasPermission('orders.index') || hasPermission('cases.index') || hasPermission('fetch-email.index') || hasPermission('suppliers.index') || hasPermission('product-details.index') || hasPermission('products.index') || hasPermission('wowchers.index') || hasPermission('imports.index') || hasPermission('ejoggas.index') || hasPermission('amazons.index') || hasPermission('groupon.index') || hasPermission('xstreamgym.index') || hasPermission('gogroopie.index') || hasPermission('shippments.index') || hasPermission('deliveries.index')"
                            class="navigation-header">
                            <span>ERP</span>
                        </li>

                        <!--                        <li v-if="hasPermission('purchase-orders.index') || hasPermission('suppliers.index') || hasPermission('product-details.index') ||     hasPermission('shipments.index')"-->
                        <!--                            :class="showManufactureMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">-->
                        <!--                            <div class="pointer" v-on:click="viewManufacture">-->
                        <!--                                <i class="bx bxs-factory px-1 py-1"></i><span-->
                        <!--                                class="menu-title bg-custom-dark w-100" data-i18n="Manufacturing">Manufacturer</span>-->
                        <!--                                <i :class="showManufactureMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>-->
                        <!--                            </div>-->
                        <!--                        </li>-->

                        <li v-if="hasPermission('purchase-orders.index') || hasPermission('suppliers.index') || hasPermission('product-details.index') ||     hasPermission('shipments.index')"
                            :class="showScmMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewScm">
                                <i class="bx bxs-package px-1 py-1"></i><span
                                class="menu-title bg-custom-dark w-100" data-i18n="Manufacturing">SCM</span>
                                <i :class="showScmMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li :class="currentRoute == 'suppliers.index'?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('suppliers.index')"
                                                  :href="route('suppliers.index')" class="px-1">
                                        <i class="bx bxs-group pr-1"></i>
                                        <span class="menu-title" data-i18n="Suppliers">Suppliers</span>
<!--                                        <i class="bx bx-x text-red-500 pl-1"></i>-->
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'product-details.index' || currentRoute == 'product-details.create' || currentRoute == 'product-details.edit' || currentRoute == 'product-details.show'?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('product-details.index')"
                                                  :href="route('product-details.index')">
                                        <i class="bx bx-purchase-tag"></i>
                                        <span class="menu-title ml-1" data-i18n="Product">Products</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'purchase-orders.index' || currentRoute == 'purchase-orders.create' || currentRoute == 'purchase-orders.edit' || currentRoute == 'purchase-orders.show'  || currentRoute == 'purchase.order.edit.invoice'  || currentRoute == 'purchase.order.create.payment'  || currentRoute == 'purchase.order.edit.payment' ? 'active nav-item':'nav-item'">
                                    <inertia-link
                                        v-if="hasPermission('purchase-orders.index')"
                                        :href="route('purchase-orders.index')">
                                        <i class=" bx bx-file"></i>
                                        <span class="menu-title ml-1" data-i18n="Purchase Orders">Purchase Orders</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'shipments.index' || currentRoute == 'shipments.create' || currentRoute == 'shipments.edit'|| currentRoute == 'shipments.show' ?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('shipments.index')"
                                                  :href="route('shipments.index')"
                                                  class="px-1">
                                        <i class="bx bxs-ship pr-1"></i>
                                        <span class="menu-title" data-i18n="Shipments">Shipments</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('warehouses.index') || hasPermission('stock-logs.index') || hasPermission('wowchers.index') || hasPermission('imports.index') ||
                        hasPermission('ejoggas.index') || hasPermission('amazons.index') ||
                        hasPermission('groupon.index') || hasPermission('xstreamgym.index') ||
                        hasPermission('gogroopie.index') || hasPermission('customers.index') ||
                        hasPermission('reviews.index') || hasPermission('orders.index') ||
                        hasPermission('cases.index') || hasPermission('fetch-email.index') ||
                        hasPermission('deliveries.index') || hasPermission('products.index')"
                            :class="showCrmMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewCrm">
                                <i class="bx bxs-bullseye px-1 py-1"></i><span
                                class="menu-title bg-custom-dark w-100" data-i18n="CRM">CRM</span>
                                <div class="float-right">
                                    <i :class="showCrmMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li v-if="hasPermission('customers.index')"
                                    :class="currentRoute == 'customers.index'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('customers.index')">
                                        <i class="bx bx-user"></i>
                                        <span class="menu-title ml-1" data-i18n="Customers">Customers</span>
                                    </inertia-link>
                                </li>
                                <li v-if="hasPermission('orders.index')"
                                    :class="currentRoute == 'orders.index' || currentRoute == 'orders.edit' || currentRoute == 'orders.show' || currentRoute == 'wowchers.index' || currentRoute == 'ejoggas.index' || currentRoute == 'amazons.index' || currentRoute == 'groupons.index' || currentRoute == 'xstreamgyms.index' || currentRoute == 'gogroopies.index' || currentRoute == 'imports.index' || currentRoute == 'imports.create' ?'active nav-item':'nav-item'">

                                    <inertia-link :href="route('orders.index')">
                                        <i class="bx bx-package"></i>
                                        <span class="menu-title ml-1" data-i18n="Orders">Orders</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'products.index'?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('products.index')"
                                                  :href="route('products.index')">
                                        <i class="bx bx-purchase-tag"></i>
                                        <span class="menu-title ml-1" data-i18n="Products">Products</span>
                                    </inertia-link>
                                </li>
                                <li v-if="hasPermission('deliveries.index')"
                                    :class="currentRoute == 'deliveries.index'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('deliveries.index')">
                                        <i class="bx bxs-truck"></i>
                                        <span class="menu-title ml-1" data-i18n="Deliveries">Deliveries</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'fetch-email.index' || currentRoute == 'fetch.specific.email'  ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('fetch-email.index')"
                                                  :href="route('fetch-email.index')">
                                        <i class="bx bxs-envelope"></i>
                                        <span class="menu-title ml-1" data-i18n="Emails">Emails</span>
                                    </inertia-link>
                                </li>
                                <li v-if="hasPermission('cases.index')"
                                    :class="currentRoute == 'cases.index'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('cases.index')">
                                        <i class="bx bx-briefcase"></i>
                                        <span class="menu-title ml-1" data-i18n="Cases">Cases</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'reviews.index'|| currentRoute == 'reviews.create'|| currentRoute == 'reviews.edit'?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('reviews.index')"
                                                  :href="route('reviews.index')">
                                        <i class="bx bxs-star"></i>
                                        <span class="menu-title ml-1" data-i18n="Reviews">Reviews</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('invoices.index') || hasPermission('deals.index')"
                            :class="showFinanceMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewFinance">
                                <i class="bx bxs-bank px-1 py-1"></i><span
                                class="menu-title bg-custom-dark w-100" data-i18n="Finance">Finance</span>
                                <div class="float-right">
                                    <i :class="showFinanceMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li>
                                    <a>
                                        <i class=" bx bx-file"></i>
                                        <span class="menu-title ml-1" data-i18n="Purchase Orders">Purchase Orders</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </a>
                                </li>
                                <li v-if="hasPermission('deals.index')"
                                    :class="currentRoute == 'deals.index'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('deals.index')">
                                        <i class="bx bx-file"></i>
                                        <span class="menu-title ml-1" data-i18n="Deals">Deals</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'invoices.index' ||currentRoute == 'invoices.create' ||currentRoute == 'invoices.edit'  ?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('invoices.index')"
                                                  :href="route('invoices.index')" class="px-1">
                                        <i class="bx bxl-invision pr-1"></i>
                                        <span class="menu-title" data-i18n="Invoices">Invoices</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'payments.index' ||currentRoute == 'payments.create' ||currentRoute == 'payments.edit'  ?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('payments.index')"
                                                  :href="route('payments.index')" class="px-1">
                                        <i class='bx bxl-paypal pr-1'></i>
                                        <!-- <i class="bx bxl-invision pr-1"></i> -->
                                        <span class="menu-title" data-i18n="Payments">Payments</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('employees.index') || hasPermission('attendence.create') || hasPermission('attendence.show')"
                            :class="showHRMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewHR">
                                <i class="bx bxs-user px-1 py-1"></i><span
                                class="menu-title bg-custom-dark w-100" data-i18n="Finance">HR</span>
                                <div class="float-right">
                                    <i :class="showHRMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li v-if="hasPermission('employees.index')"
                                    :class="currentRoute == 'employees.index' || currentRoute == 'employees.edit'|| currentRoute == 'employees.show' ?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('employees.index')">
                                        <i class="bx bx-user"></i>

                                        <span class="menu-title ml-1" data-i18n="Deals">Employees</span>
                                    </inertia-link>
                                </li>
                                <li v-if="hasPermission('attendence.create')"
                                    :class="currentRoute == 'attendence.import'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('attendence.import')">
                                        <i class="bx bx-time"></i>
                                        <span class="menu-title ml-1" data-i18n="Deals">Attendence</span>
                                    </inertia-link>
                                </li>
                                <li
                                    :class="currentRoute == 'payrolls.index'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('payrolls.index')">
                                        <i class="bx bx-money"></i>
                                        <span class="menu-title ml-1" data-i18n="payrolls">Payroll</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('orders.create') || hasPermission('stock-logs.create')"
                            :class="showReportMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewReport">
                                <i class="bx bxs-pie-chart-alt-2 px-1 py-1"></i><span
                                class="menu-title bg-custom-dark w-100">Reports</span>
                                <div class="float-right">
                                    <i :class="showReportMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li :class="currentRoute == 'sale.report.create' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('orders.create')"
                                                  :href="route('sale.report.create')" class="px-1">
                                        <i class="bx bx-align-left pr-1"></i>
                                        <span class="menu-title" data-i18n="Sales">Sales</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'stock.report.create' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('stock-logs.create')"
                                                  :href="route('stock.report.create')" class="px-1">
                                        <i class="bx bx-package pr-1"></i>
                                        <span class="menu-title" data-i18n="Stock">Stock</span>
                                    </inertia-link>
                                </li>
                                <li>
                                    <a>
                                        <i class="bx bx-time"></i>
                                        <span class="menu-title ml-1" data-i18n="Deals">Attendence</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <i class="bx bx-money"></i>
                                        <span class="menu-title ml-1" data-i18n="payrolls">Payroll</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </a>
                                </li>
                                <li>
                                    <a>
                                        <i class="bx bx-briefcase"></i>
                                        <span class="menu-title ml-1" data-i18n="Cases">Cases</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('user.index') || hasPermission('companies.index') || hasPermission('email-settings.index') ||hasPermission('payment-gateways.index') ||hasPermission('exchanges-rates.index') ||hasPermission('channels.index')"
                            :class="showAdminMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewAdmin">
                                <i class="bx bxs-cog px-1 py-1"></i>
                                <span class="menu-title bg-custom-dark w-100" data-i18n="Admin">Admin</span>
                                <div class="float-right">
                                    <i :class="showAdminMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li :class="currentRoute == 'company.users.index' || currentRoute == 'company.users.create' || currentRoute == 'company.users.edit' || currentRoute == 'company.users.show' ? 'active nav-item' : 'nav-item'">
                                    <inertia-link v-if="hasPermission('user.index')"
                                                  :href="route('company.users.index')">
                                        <i class="bx bx-user pr-1"></i>
                                        <span class="menu-title" data-i18n="Users">Users</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'companies.index' || currentRoute == 'companies.create' || currentRoute == 'companies.edit' || currentRoute == 'companies.show' ?'active nav-item':'nav-item'">
                                    <inertia-link
                                        v-if="$page.props.user.subscription || is_super || hasPermission('companies.index')"
                                        :href="route('companies.index')">
                                        <i class="bx bx-building pr-1"></i>
                                        <span class="menu-title" data-i18n="Companies">Companies</span>
                                    </inertia-link>
                                </li>
                                <li v-if="hasPermission('email-settings.index')"
                                    :class="currentRoute == 'email-settings.index' || currentRoute == 'email-settings.show' || currentRoute == 'email-settings.edit' || currentRoute == 'email-settings.create'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('email-settings.index')">
                                        <i class="bx bx-envelope pr-1"></i>
                                        <span class="menu-title" data-i18n="Email settings">Email settings</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'payment-gateways.index' || currentRoute == 'payment-gateways.create' || currentRoute == 'payment-gateways.edit' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('payment-gateways.index')"
                                                  :href="route('payment-gateways.index')">
                                        <i class="bx bx-credit-card pr-1"></i>
                                        <span class="menu-title" data-i18n="Payment Gateways">Payment Gateways</span>
                                    </inertia-link>
                                </li>
                                <!-- <li :class="currentRoute == 'currency-converters'?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('exchanges-rates.index')"
                                                  :href="route('currency-converters')">
                                        <i class="bx bx-coin-stack pr-1"></i>
                                        <span class="menu-title" data-i18n="Currency Conversion">Currencies</span>
                                    </inertia-link>
                                </li> -->
                                <li v-if="hasPermission('channels.index')"
                                    :class="currentRoute == 'channels.index'?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('channels.index')">
                                        <i class="bx bx-transfer pr-1"></i>
                                        <span class="menu-title" data-i18n="Channels">Channels</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </inertia-link>
                                </li>
                                <li v-if="is_owner || is_super || hasPermission('subscriptions.index')"
                                    :class="$page.props.currentRouteName == 'subscriptions.index'  ?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('subscriptions.index')">
                                        <i class="bx bx-collection pr-1"></i>
                                        <span class="menu-title" data-i18n="Chat">Subscriptions</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </inertia-link>
                                </li>
                                <li
                                    :class="$page.props.currentRouteName == 'logs.index'  ?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('logs.index')">
                                        <i class="bx bx-history pr-1"></i>
                                        <span class="menu-title" data-i18n="Chat">Logs</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'stock-logs.index' || currentRoute == 'stock-logs.create' ||currentRoute == 'stock-logs.edit' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('stock-logs.index')"
                                                  :href="route('stock-logs.index')">
                                        <i class="bx bx-box pr-1"></i>
                                        <span class="menu-title" data-i18n="Chat">Stock Log</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'warehouses.index' ||currentRoute == 'warehouses.create' ||currentRoute == 'warehouses.edit'  ?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('warehouses.index')"
                                                  :href="route('warehouses.index')"
                                                  class="px-1">
                                        <i class="bx bx-store-alt pr-1"></i>
                                        <span class="menu-title" data-i18n="Warehouses">Warehouses</span>
                                        <i class="bx bx-x text-red-500 pl-1"></i>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('case.index') || hasPermission('product-stocks.index') || hasPermission('warehouse-stocks.index') || hasPermission('stock-logs.index') || hasPermission('containers.index') || hasPermission('collections.index') || hasPermission('warehouse.index') || hasPermission('calender.index') || hasPermission('delivery.index') || hasPermission('order.index')"
                            class="navigation-header">
                            <span>Fulfillment</span>
                        </li>
                        <li v-if="hasPermission('calendar.index')"
                            :class="currentRoute == 'calendar.index' ||currentRoute == 'calendar.create' ||currentRoute == 'calendar.edit' ||currentRoute == 'calendar.show'  ?'active nav-item':'nav-item'">
                            <inertia-link :href="route('calendar.index')" class="px-1">
                                <i class="bx bx-notepad pr-1"></i>
                                <span class="menu-title" data-i18n="Calendar">Calendar</span>
                            </inertia-link>
                        </li>

                        <li v-if="hasPermission('product-stocks.index') || hasPermission('warehouse-stocks.index') || hasPermission('stock-log.index')"
                            :class="showstocksMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewStocks">
                                <i class="bx bxl-dropbox px-1 py-1"></i>
                                <span class="menu-title bg-custom-dark w-100" data-i18n="Stocks">Stocks</span>
                                <div class="float-right">
                                    <i :class="showstocksMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li :class="currentRoute == 'stock-log.index' || currentRoute == 'stock-log.create' ||currentRoute == 'stock-log.edit' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('stock-log.index')"
                                                  :href="route('stock-log.index')">
                                        <i class="bx bxs-box"></i>
                                        <span class="menu-title ml-1" data-i18n="Stocks">Stock Log</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'product-stocks.index' || currentRoute == 'product-stocks.create' ||currentRoute == 'product-stocks.edit' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('product-stocks.index')"
                                                  :href="route('product-stocks.index')">
                                        <i class="bx bxs-inbox"></i>
                                        <span class="menu-title ml-1" data-i18n="Product Stocks">Product Stocks</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'warehouse-stocks.index' || currentRoute == 'warehouse-stocks.create' ||currentRoute == 'warehouse-stocks.edit' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('warehouse-stocks.index')"
                                                  :href="route('warehouse-stocks.index')">
                                        <i class="bx bxs-building-house"></i>
                                        <span class="menu-title ml-1"
                                              data-i18n="Warehouse Stocks">Warehouse Stocks</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('containers.index') || hasPermission('collections.index') || hasPermission('warehouse-shipments.index')"
                            :class="showGoodsInMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewGoodsIn">
                                <i class="bx bxs-downvote px-1 py-1"></i>
                                <span class="menu-title bg-custom-dark w-100" data-i18n="Goods In">Goods In</span>
                                <div class="float-right">
                                    <i :class="showGoodsInMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <!--                                <li-->
                                <!--                                    :class="currentRoute == 'containers.index' ||currentRoute == 'containers.create' ||currentRoute == 'containers.edit'  ? 'active nav-item' : 'nav-item'">-->
                                <!--                                    <inertia-link-->
                                <!--                                        v-if="hasPermission('containers.index')" :href="route('containers.index')">-->
                                <!--                                        <i class="bx bxs-ship"></i>-->
                                <!--                                        <span class="menu-title  ml-1" data-i18n="Containers">Containers</span>-->
                                <!--                                    </inertia-link>-->
                                <!--                                </li>-->
                                <!--                                <li v-if="hasPermission('collections.index')"-->
                                <!--                                    :class="currentRoute == 'collections.index' ? 'active nav-item' : 'nav-item'">-->
                                <!--                                    <inertia-link :href="route('collections.index')">-->
                                <!--                                        <i class="bx bxs-bus"></i>-->
                                <!--                                        <span class="menu-title ml-1" data-i18n="Collections">Collections</span>-->
                                <!--                                    </inertia-link>-->
                                <!--                                </li>-->
                                <li :class="currentRoute == 'warehouse-shipments.index' ||currentRoute == 'warehouse-shipments.create' ||currentRoute == 'warehouse-shipments.edit'  ? 'active nav-item' : 'nav-item'">
                                    <inertia-link
                                        :href="route('warehouse-shipments.index')">
                                        <i class="bx bxs-ship"></i>
                                        <span class="menu-title  ml-1" data-i18n="Containers">Shipment</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="hasPermission('delivery.index') || hasPermission('order.index')"
                            :class="showGoodsOutMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewGoodsOut">
                                <i class="bx bxs-upvote px-1 py-1"></i>
                                <span class="menu-title bg-custom-dark w-100" data-i18n="Goods Out">Goods Out</span>
                                <div class="float-right">
                                    <i :class="showGoodsOutMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li v-if="hasPermission('order.index')"
                                    :class="currentRoute == 'order.index' || currentRoute == 'order.create' || currentRoute == 'order.edit' || currentRoute == 'order.show'?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('order.index')" :href="route('order.index')">
                                        <i class="bx bx-package"></i>
                                        <span class="menu-title ml-1" data-i18n="Order">Fulfilment Order</span>
                                    </inertia-link>
                                </li>
                                <li
                                    :class="currentRoute == 'delivery.index'?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('delivery.index')"
                                                  :href="route('delivery.index')">
                                        <i class="bx bxs-truck"></i>
                                        <span class="menu-title ml-1" data-i18n="Deliveries">Deliveries</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li
                            :class="currentRoute == 'case.index'?'active nav-item':'nav-item'">
                            <inertia-link v-if="hasPermission('case.index')"
                                          :href="route('case.index')">
                                <i class="bx bx-briefcase"></i>
                                <span class="menu-title" data-i18n="Cases">Cases</span>
                            </inertia-link>
                        </li>

                        <li>
                            <inertia-link v-if="is_super" href="#">
                                <i class="bx bxs-coupon"></i>
                                <span class="menu-title" data-i18n="Currency Conversion">Settings-Logo</span>
                            </inertia-link>
                        </li>
                        <li v-if="hasPermission('users.index') || hasPermission('warehouse.index') || hasPermission('building.index') || hasPermission('email-setting.index') || hasPermission('company.index') || hasPermission('quotations.index') || hasPermission('quotation-requests.index') || hasPermission('questionnaires.index')"
                            class="navigation-header">
                            <span>Fulfillment Admin</span>
                        </li>
                        <li :class="currentRoute == 'companys.users.index' || currentRoute == 'companys.users.create' || currentRoute == 'companys.users.edit' || currentRoute == 'companys.users.show' ? 'active nav-item' : 'nav-item'">
                            <inertia-link v-if="hasPermission('users.index')" :href="route('companys.users.index')">
                                <i class="bx bxs-user"></i>
                                <span class="menu-title" data-i18n="Users">Users</span>
                            </inertia-link>
                        </li>
                        <li :class="currentRoute == 'warehouse.index' ||currentRoute == 'warehouse.create' ||currentRoute == 'warehouse.edit'  ?'active nav-item':'nav-item'">
                            <inertia-link v-if="hasPermission('warehouse.index')"
                                          :href="route('warehouse.index')"
                                          class="px-1">
                                <i class="bx bxs-store-alt pr-1"></i>
                                <span class="menu-title" data-i18n="Warehouses">Warehouses</span>
                            </inertia-link>
                        </li>
                        <li :class="currentRoute == 'building.index' || currentRoute == 'building.create' || currentRoute == 'building.edit' || currentRoute == 'building.show'||currentRoute == 'section.create' || currentRoute == 'section.edit' ||currentRoute == 'section.show'||currentRoute == 'aisle.create' || currentRoute == 'aisle.edit' ||currentRoute == 'aisle.show'||currentRoute == 'bay.create' || currentRoute == 'bay.edit' ||currentRoute == 'bay.show'||currentRoute == 'level.create' || currentRoute == 'level.edit' ||currentRoute == 'level.show' ||currentRoute == 'bin.create' || currentRoute == 'bin.edit' ||currentRoute == 'bin.show'  ?'active nav-item':'nav-item'">
                            <inertia-link v-if="hasPermission('building.index')" :href="route('building.index')"
                                          class="px-1">
                                <i class="bx bx-building pr-1"></i>
                                <span class="menu-title" data-i18n="Chat">Building</span>
                            </inertia-link>
                        </li>
                        <li v-if="hasPermission('email-setting.index')"
                            :class="currentRoute == 'email-setting.index' || currentRoute == 'email-setting.show' || currentRoute == 'email-setting.edit' || currentRoute == 'email-setting.create'?'active nav-item':'nav-item'">
                            <inertia-link :href="route('email-setting.index')">
                                <i class="bx bxs-envelope"></i>
                                <span class="menu-title" data-i18n="Email settings">Email settings</span>
                            </inertia-link>
                        </li>
                        <li :class="currentRoute == 'company.index' || currentRoute == 'company.create' || currentRoute == 'company.edit' || currentRoute == 'company.show' ?'active nav-item':'nav-item'">
                            <inertia-link
                                v-if="hasPermission('company.index')" :href="route('company.index')">
                                <i class="bx bxs-school"></i>
                                <span class="menu-title" data-i18n="Company">Companies</span>
                            </inertia-link>
                        </li>

                        <li v-if="hasPermission('quotations.index') || hasPermission('quotation-requests.index') || hasPermission('questionnaires.index')"
                            :class="showQuotesMenu ? 'nav-item bg-custom-dark has-sub sidebar-group-active open nav-active' : 'nav-item bg-custom-dark has-sub'">
                            <div class="pointer" v-on:click="viewQuotes">
                                <i class="bx bxs-quote-left px-1 py-1"></i>
                                <span class="menu-title bg-custom-dark w-100" data-i18n="Warehouses">Quotes</span>
                                <div class="float-right">
                                    <i :class="showQuotesMenu ? 'bx bx-chevron-up float-right px-1 py-1' : 'bx bx-chevron-right float-right px-1 py-1'"></i>
                                </div>
                            </div>
                            <ul class="menu-contentty bg-custom-dark">
                                <li :class="currentRoute == 'quotation-requests.index' || currentRoute == 'quotation-requests.create' || currentRoute == 'quotation-requests.edit' ||currentRoute == 'quotation-requests.show'  ?'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('quotation-requests.index')"
                                                  :href="route('quotation-requests.index')"
                                                  class="px-1">
                                        <i class="bx bxs-message-square pr-1"></i>
                                        <span class="menu-title" data-i18n="Quote Reques">Quote Request</span>
                                    </inertia-link>
                                </li>
                                <li v-if="hasPermission('quotations.index')"
                                    :class="currentRoute == 'quotations.index' ||currentRoute == 'quotations.create' || currentRoute == 'quotations.edit' ||currentRoute == 'quotations.show'  ?'active nav-item':'nav-item'">
                                    <inertia-link :href="route('quotations.index')" class="px-1">
                                        <i class="bx bxs-message-dots pr-1"></i>
                                        <span class="menu-title" data-i18n="Quote">Quote Response</span>
                                    </inertia-link>
                                </li>
                                <li :class="currentRoute == 'questionnaires.index' || currentRoute == 'questionnaires.create' || currentRoute == 'questionnaires.edit' ? 'active nav-item':'nav-item'">
                                    <inertia-link v-if="hasPermission('questionnaires.index')"
                                                  :href="route('questionnaires.index')"
                                                  class="px-1">
                                        <i class="bx bxs-quote-right pr-1"></i>
                                        <span class="menu-title" data-i18n="Questions">Quote Questions</span>
                                    </inertia-link>
                                </li>
                            </ul>
                        </li>

                        <li v-if="is_super">
                            <inertia-link href="#">
                                <i class="bx bxs-coupon"></i>
                                <span class="menu-title" data-i18n="Currency Conversion">Settings-Logo</span>
                            </inertia-link>
                        </li>

                        <li v-if="is_super"
                            class="navigation-header">
                            <span>Super Admin</span>
                        </li>

                        <li :class="currentRoute == 'companys.index' || currentRoute == 'companys.create' || currentRoute == 'companys.edit' || currentRoute == 'companys.show' ?'active nav-item':'nav-item'">
                            <inertia-link v-if="is_super"
                                          :href="route('companys.index')">
                                <i class="bx bxs-school"></i>
                                <span class="menu-title" data-i18n="Companies">Companies</span>
                            </inertia-link>
                        </li>
                        <li :class="currentRoute == 'modules.index' || currentRoute == 'modules.create' || currentRoute == 'modules.edit' || currentRoute == 'modules.show' ?'active nav-item':'nav-item'">
                            <inertia-link v-if="is_super"
                                          :href="route('modules.index')">
                                <i class="bx bxl-play-store"></i>
                                <span class="menu-title" data-i18n="Modules">Modules</span>
                            </inertia-link>
                        </li>
                        <li :class="currentRoute == 'packages.index' || currentRoute == 'packages.create' || currentRoute == 'packages.edit' || currentRoute == 'packages.show' ?'active nav-item':'nav-item'">
                            <inertia-link v-if="is_super"
                                          :href="route('packages.index')">
                                <i class="bx bxs-package"></i>
                                <span class="menu-title" data-i18n="Packages">Packages</span>
                            </inertia-link>
                        </li>
                        <li :class="currentRoute == 'roles.index' || currentRoute == 'roles.create' || currentRoute == 'roles.edit' || currentRoute == 'roles.show' ? 'active nav-item' : 'nav-item'">
                            <inertia-link v-if="is_super"
                                          :href="route('roles.index')">
                                <i class="bx bx-git-merge"></i>
                                <span class="menu-title" data-i18n="Roles">Roles</span>
                            </inertia-link>
                        </li>
                        <li>
                            <inertia-link v-if="is_super" href="#">
                                <i class="bx bx-command"></i>
                                <span class="menu-title" data-i18n="Roles">Policies</span>
                            </inertia-link>
                        </li>
                        <li>
                            <inertia-link v-if="is_super" href="#">
                                <i class="bx bxs-stopwatch"></i>
                                <span class="menu-title" data-i18n="Roles">Lookups</span>
                            </inertia-link>
                        </li>
                        <li :class="currentRoute == 'exchanges-rates.index' || currentRoute == 'exchanges-rates.create' || currentRoute == 'exchanges-rates.edit' || currentRoute == 'exchanges-rates.show' ? 'active nav-item':'nav-item'">
                            <inertia-link v-if="is_super"
                                          :href="route('exchanges-rates.index')">
                                <i class="bx bx-money"></i>
                                <span class="menu-title" data-i18n="Exchange Rate">Exchange Rate</span>
                            </inertia-link>
                        </li>
                        <li v-if="is_super"
                            :class="currentRoute == 'courriers.index' ||currentRoute == 'courriers.create' || currentRoute == 'courriers.edit' ||currentRoute == 'courriers.show'  ? 'active nav-item':'nav-item'">
                            <inertia-link :href="route('courriers.index')" class="px-1">
                                <i class="bx bxs-cart-alt"></i>
                                <span class="menu-title" data-i18n="Courrier">Courrier</span>
                            </inertia-link>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
import {computed} from "vue";
import {usePage} from "@inertiajs/inertia-vue3";
import Pagination from "./Pagination";

export default {

    name: "SideBar",
    components:
        {
            Pagination
        },
    data() {
        return {
            is_super: false,
            is_admin: false,
            is_owner: false,
            openMenu: null,
            showAdminMenu: false,
            showQuotesMenu: false,
            showManufactureMenu: false,
            showScmMenu: false,
            showCrmMenu: false,
            showHRMenu: false,
            showFinanceMenu: false,
            showReportMenu: false,
            showGoodsInMenu: false,
            showGoodsOutMenu: false,
            showstocksMenu: false,
            showstockMenu: false,
        }
    }
    ,
    setup() {
        const permissions = computed(() => usePage().props.auth.permissions);
        return {permissions}
    }
    ,
    computed: {


        currentRoute() {
            return this.$page.props.currentRouteName;
        }
    },
    watch: {
        currentRoute: function (newVal) {
            this.showGoodsInMenu = newVal;
            this.showQuotesMenu = newVal;
            this.showManufactureMenu = newVal;
            this.showScmMenu = newVal;
            this.showCrmMenu = newVal;
            this.showHRMenu = newVal;
            this.showFinanceMenu = newVal;
            this.showReportMenu = newVal;
            this.showGoodsOutMenu = newVal;
            this.showstocksMenu = newVal;
            this.showstockMenu = newVal;
            this.showAdminMenu = newVal;
        }
    }
    ,
    beforeMount() {
        this.showQuotesMenuOnLoad()
        this.showManufactureMenuOnLoad()
        this.showScmMenuOnLoad()
        this.showCrmMenuOnLoad()
        this.showHRMenuOnLoad()
        this.showFinanceMenuOnLoad()
        this.showReportMenuOnLoad()
        this.showGoodsInMenuOnLoad()
        this.showGoodsOutMenuOnLoad()
        this.showstocksMenuOnLoad()
        this.showstockMenuOnLoad()
        this.showAdminMenuOnLoad()
    }
    ,
    mounted() {
        this.$page.props.currentRouteName

        if (this.$page.props.auth.user.is_super == 1) {
            this.is_super = true
        }
    },
    methods: {

        showQuotesMenuOnLoad() {
            let manufactureMenuItems = ['questionnaires.index', 'questionnaires.create', 'questionnaires.show', 'questionnaires.edit', 'quotations.index', 'quotations.create', 'quotations.index', 'quotations.edit', 'quotations.show', 'quotation-requests.index', 'quotation-requests.create', 'quotation-requests.edit', 'quotation-requests.show'];
            if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
                this.showQuotesMenu = true;
            }
        },

        showGoodsOutMenuOnLoad() {
            let manufactureMenuItems = ['delivery.index', 'delivery.create', 'delivery.show', 'delivery.edit', 'order.index', 'order.create', 'order.show', 'order.edit'];

            if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
                this.showGoodsOutMenu = true;
            }
        },

        showstocksMenuOnLoad() {
            let manufactureMenuItems = ['product-stocks.index', 'product-stocks.edit', 'product-stocks.create', 'warehouse-stocks.create', 'warehouse-stocks.index', 'warehouse-stocks.edit', 'stock-log.edit', 'stock-log.create', 'stock-log.index',];
            if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
                this.showstocksMenu = true;
            }
        },

        showstockMenuOnLoad() {
            let manufactureMenuItems = ['stock-logs.edit', 'stock-logs.create', 'stock-logs.index',];
            if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
                this.showstockMenu = true;
            }
        },


        showAdminMenuOnLoad() {
            let manufactureMenuItems = ['company.users.index', 'companies.create', 'companies.edit', 'companies.show', 'companies.index', 'email-settings.create', 'email-settings.edit', 'email-settings.index', 'payment-gateways.create', 'payment-gateways.edit', 'payment-gateways.index', 'exchanges-rates.create', 'exchanges-rates.edit', 'exchanges-rates.index', 'channels.create', 'channels.edit', 'channels.index'];
            if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
                this.showAdminMenu = true;
            }
        },


        showGoodsInMenuOnLoad() {
            let manufactureMenuItems = ['warehouse-shipments.index', 'warehouse-shipments.create', 'warehouse-shipments.edit', 'containers.index', 'containers.create', 'containers.edit', 'collections.index', 'collections.create', 'collections.edit', 'collections.show'];
            if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
                this.showGoodsInMenu = true;
            }
        },

        showManufactureMenuOnLoad() {
            // let manufactureMenuItems = ['suppliers.index', 'suppliers.create', 'suppliers.edit', 'suppliers.show', 'product-details.index', 'product-details.create', 'product-details.edit', 'shipments.index', 'shipments.create', 'shipments.edit', 'shipments.show', 'purchase-orders.index', 'purchase-orders.create', 'purchase-orders.edit'];
            //
            // if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
            //     this.showManufactureMenu = true;
            // }
        },
        showScmMenuOnLoad() {
            let manufactureMenuItems = ['suppliers.index', 'suppliers.create', 'suppliers.edit', 'suppliers.show', 'product-details.index', 'product-details.create', 'product-details.show', 'product-details.edit', 'shipments.index', 'shipments.create', 'shipments.edit', 'shipments.show', 'purchase-orders.index', 'purchase-orders.create', 'purchase-orders.edit'];

            if (manufactureMenuItems.indexOf(this.currentRoute) > -1) {
                this.showScmMenu = true;
            }
        },

        showCrmMenuOnLoad() {
            let adminsMenuItems = ['warehouses.index', 'warehouses.create', 'warehouses.edit', 'stock-logs.create', 'stock-logs.edit', 'stock-logs.index', 'spare-parts.index', 'spare-parts.create', 'spare-parts.edit', 'fetch.specific.email', 'orders.index', 'orders.show', 'orders.edit', 'wowchers.index', 'imports.index', 'imports.create', 'amazons.index', 'ejoggas.index', 'groupons.index', 'xstreamgyms.index', 'gogroopies.index', 'reviews.index', 'reviews.create', 'reviews.edit', 'customers.index', 'cases.index', 'deliveries.index', 'fetch-email.index', 'products.index', 'products.create', 'products.edit'];

            if (adminsMenuItems.indexOf(this.currentRoute) > -1) {
                this.showCrmMenu = true;
            }
        },

        showFinanceMenuOnLoad() {
            let adminsMenuItems = ['payments.index', 'payments.create', 'payments.edit', 'invoices.index', 'invoices.create', 'invoices.edit', 'invoices.show', 'deals.index', 'deals.create', 'deals.edit', 'deals.show'];
            if (adminsMenuItems.indexOf(this.currentRoute) > -1) {
                this.showFinanceMenu = true;
            }
        },

        showHRMenuOnLoad() {
            let adminsMenuItems = ['employees.index', 'employees.create', 'employees.edit', 'employees.show', 'employees.index', 'attendence.import', 'attendence.show'];
            if (adminsMenuItems.indexOf(this.currentRoute) > -1) {
                this.showHRMenu = true;
            }
        },


        showReportMenuOnLoad() {
            let adminsMenuItems = ['sale.report.create', 'stock.report.create'];
            if (adminsMenuItems.indexOf(this.currentRoute) > -1) {
                this.showReportMenu = true;
            }
        },

        viewManufacture() {
            this.showManufactureMenu = !this.showManufactureMenu
            this.showGoodsInMenu = false;
            this.showScmMenu = false;
            this.showHRMenu = false;
            this.showQuotesMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
            this.showGoodsOutMenu = false;
            this.showstocksMenu = false;
            this.showstockMenu = false;
            this.showAdminMenu = false;
        },

        viewScm() {
            this.showScmMenu = !this.showScmMenu
            this.showManufactureMenu = false;
            this.showGoodsInMenu = false;
            this.showQuotesMenu = false;
            this.showHRMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
            this.showGoodsOutMenu = false;
            this.showstocksMenu = false;
            this.showstockMenu = false;
        },
        viewAdmin() {
            this.showAdminMenu = !this.showAdminMenu
            this.showScmMenu = false
            this.showManufactureMenu = false;
            this.showHRMenu = false;
            this.showGoodsInMenu = false;
            this.showQuotesMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
            this.showGoodsOutMenu = false;
            this.showstocksMenu = false;
            this.showstockMenu = false;
        },

        viewGoodsIn() {
            this.showGoodsInMenu = !this.showGoodsInMenu;
            this.showManufactureMenu = false;
            this.showQuotesMenu = false;
            this.showScmMenu = false;
            this.showCrmMenu = false;
            this.showHRMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
            this.showGoodsOutMenu = false;
            this.showstocksMenu = false;
            this.showAdminMenu = false;
            this.showstockMenu = false;
        },

        viewGoodsOut() {
            this.showGoodsOutMenu = !this.showGoodsOutMenu;
            this.showGoodsInMenu = false;
            this.showManufactureMenu = false;
            this.showScmMenu = false;
            this.showHRMenu = false;
            this.showQuotesMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showAdminMenu = false;
            this.showReportMenu = false;
            this.showstocksMenu = false;
            this.showstockMenu = false;
        },

        viewQuotes() {
            this.showQuotesMenu = !this.showQuotesMenu;
            this.showGoodsOutMenu = false;
            this.showGoodsInMenu = false;
            this.showHRMenu = false;
            this.showScmMenu = false;
            this.showManufactureMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
            this.showAdminMenu = false;
            this.showstocksMenu = false;
            this.showstockMenu = false;
        },

        viewStocks() {
            this.showstocksMenu = !this.showstocksMenu;
            this.showGoodsOutMenu = false;
            this.showHRMenu = false;
            this.showGoodsInMenu = false;
            this.showAdminMenu = false;
            this.showstockMenu = false;
            this.showScmMenu = false;
            this.showManufactureMenu = false;
            this.showQuotesMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
        },

        viewStock() {
            this.showstockMenu = !this.showstockMenu;
            this.showstocksMenu = false;
            this.showHRMenu = false;
            this.showGoodsOutMenu = false;
            this.showAdminMenu = false;
            this.showScmMenu = false;
            this.showGoodsInMenu = false;
            this.showManufactureMenu = false;
            this.showQuotesMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
        },

        viewCrm() {
            this.showCrmMenu = !this.showCrmMenu;
            this.showstocksMenu = false;
            this.showHRMenu = false;
            this.showstockMenu = false;
            this.showGoodsOutMenu = false;
            this.showAdminMenu = false;
            this.showScmMenu = false;
            this.showGoodsInMenu = false;
            this.showManufactureMenu = false;
            this.showQuotesMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
        },

        viewHR() {
            this.showHRMenu = !this.showHRMenu;
            this.showstocksMenu = false;
            this.showGoodsOutMenu = false;
            this.showstockMenu = false;
            this.showAdminMenu = false;
            this.showScmMenu = false;
            this.showCrmMenu = false;
            this.showGoodsInMenu = false;
            this.showManufactureMenu = false;
            this.showQuotesMenu = false;
            this.showFinanceMenu = false;
            this.showReportMenu = false;
        },

        viewFinance() {
            this.showFinanceMenu = !this.showFinanceMenu;
            this.showCrmMenu = false;
            this.showHRMenu = false;
            this.showstocksMenu = false;
            this.showstockMenu = false;
            this.showAdminMenu = false;
            this.showGoodsOutMenu = false;
            this.showScmMenu = false;
            this.showGoodsInMenu = false;
            this.showManufactureMenu = false;
            this.showQuotesMenu = false;
            this.showReportMenu = false;
        },

        viewReport() {
            this.showReportMenu = !this.showReportMenu
            this.showManufactureMenu = false;
            this.showHRMenu = false;
            this.showGoodsInMenu = false;
            this.showCrmMenu = false;
            this.showFinanceMenu = false;
            this.showScmMenu = false;
            this.showGoodsOutMenu = false;
            this.showAdminMenu = false;
            this.showstocksMenu = false;
            this.showstockMenu = false;
        },
    }
}
</script>
<style scoped>


.partnerLogo {
    width: 21px;
    height: 21px;
}

.active {
    background: rgba(90, 141, 238, 0.15);
    border-radius: 7px;
}

.orders {
    padding: 0px;
    margin-left: 18px;
    margin-top: 11px;
    margin-bottom: 0px;
    color: #bac0c7;
    letter-spacing: 1px;
}

.scroll {
    position: fixed;
    width: 150px;
    overflow-y: scroll;
    top: 0;
    bottom: 0;
}

.red {
    filter: invert(20%) sepia(97%) saturate(4013%) hue-rotate(353deg) brightness(93%) contrast(127%);
}

.partnerLogo {
    width: 21px;
    height: 21px;
}

.orders {
    padding: 0px;
    margin-left: 18px;
    margin-top: 11px;
    margin-bottom: 0px;
    color: #bac0c7;
    letter-spacing: 1px;
}

.nav-active {
    border-radius: 7px !important;
    background-color: #eceded !important;
}

.scroll {
    position: fixed;
    width: 150px;
    overflow-y: scroll;
    top: 0;
    bottom: 0;
}

.red {
    filter: invert(20%) sepia(97%) saturate(4013%) hue-rotate(353deg) brightness(93%) contrast(127%);
}
</style>
