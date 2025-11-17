<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <h5>ERP/Customers</h5>
            </div>
        </div>
        <div class="row pb-3" id="table-hover-row">
            <div class="col-12">
                <div class="card-one py-0 my-0 bg-white">
                    <div class="card-content">
                        <div data-repeater-list="group-a">
                            <div>
                                <div class="top d-flex flex-wrap">
                                    <div class="action-filters flex-grow-1">
                                        <div id="DataTables_Table_0_filter" class="dataTables_filter">
                                            <div
                                                class="input-group form-group d-flex position-relative mt-1 px-2 pr-md-0">
                                                <input type="text" class="form-control border-light-gray btn-height"
                                                       placeholder="Search..."
                                                       aria-label="Search"
                                                       aria-describedby="basic-addon2" v-model="query.query"
                                                       @change="search">
                                                <div class="input-group-append">
                                                    <button class="input-group-text search-btn" @change="search">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23"
                                                             viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                             stroke-width="2" stroke-linecap="round"
                                                             stroke-linejoin="round"
                                                             class="feather feather-search feather-16 pb-0 mb-0 mt-0">
                                                            <circle cx="11" cy="11" r="8"></circle>
                                                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                                        </svg>
                                                    </button>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="actions action-btns d-flex align-items-center sort-dropdown pl-1">
                                        <div class="dropdown md:w-1/2 sm:w-1 pr-1 filter-dropdown">
                                            <button aria-expanded="false" aria-haspopup="true"
                                                    class="btn border dropdown-toggle w-100" data-toggle="dropdown"
                                                    type="button">
                                                Filter
                                            </button>
                                            <div aria-labelledby=""
                                                 class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 @click="stopPropagation">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Channel</h6>
                                                        <span class="primary pl-20 ml-2 pointer"
                                                              @click="resetFilter">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1">
                                                        <p class="tag">
                                                            <input id="ejogga" v-model="query.ejogga" name="ejogga"
                                                                   type="checkbox">
                                                            <label class="pl-1 py-0 my-0" for="ejogga">Ejogga</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input id="wowchar" v-model="query.wowchar" name="wowchar"
                                                                   type="checkbox">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="Wowchar">Wowchar</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input id="gogroopie" v-model="query.gogroopie"
                                                                   name="gogroopie"
                                                                   type="checkbox">
                                                            <label
                                                                class="pl-1 py-0 my-0"
                                                                for="gogroopie">Gogroopie</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input id="xstreamgym" v-model="query.xstreamgym"
                                                                   name="xstreamgym"
                                                                   type="checkbox">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="Xstreamgym">Xstreamgym</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input id="groupon" v-model="query.groupon"
                                                                   name="groupon" 
                                                                   type="checkbox">
                                                            <label
                                                                class="pl-1 py-0 my-0" for="groupon">Groupon</label>
                                                        </p>
                                                        <p class="tag">
                                                            <input id="amazon" v-model="query.amazon"
                                                                   name="amazon"
                                                                   type="checkbox">
                                                            <label
                                                                class="pl-1 py-0 my-0"
                                                                for="amazon">Amazon</label>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider py-0 my-0"></div>
                                                <div class="col-12 pl-2">
                                                    <p class="pt-1">
                                                        <button id="asc"
                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order"
                                                                type="button"
                                                                @click="filter">
                                                            Filter
                                                        </button>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="dropdown w-100 pr-2 sort-dropdown2">
                                            <button class="btn border dropdown-toggle w-100" type="button"
                                                    data-toggle="dropdown" aria-haspopup="true"
                                                    aria-expanded="false">
                                                Sort
                                            </button>
                                            <div class="dropdown-menu dropdown-menu-right py-0 my-0 custom-dropdown"
                                                 aria-labelledby="" @click="stopPropagation">
                                                <div class="col-12 pl-2 pt-1">
                                                    <div class="d-inline-flex w-100">
                                                        <h6 class="py-0 my-0">Sort</h6>
                                                        <span class="primary pl-20 ml-2 pointer" @click="resetSort">Reset</span>
                                                    </div>
                                                    <div class="align-items-center text-base pt-1 ">
                                                        <p class="tag">
                                                            <input type="checkbox" name="name" id="name"
                                                                   v-model="query.name">
                                                            <label class="pl-1 py-0 my-0" for="name">
                                                                NAME</label>
                                                        </p>
                                                    </div>
                                                    <div class="align-items-center text-base">
                                                        <p class="tag">
                                                            <input type="checkbox" name="address1_2" id="address1_2"
                                                                   v-model="query.address1_2">
                                                            <label class="pl-1 py-0 my-0"
                                                                   for="address1_2">ADDRESS</label>
                                                        </p>
                                                    </div>
                                                    <div class="align-items-center text-base ">
                                                        <p class="tag">
                                                            <input type="checkbox" name="email" id="email"
                                                                   v-model="query.email">
                                                            <label class="pl-1 py-0 my-0" for="email">EMAIL</label>
                                                        </p>
                                                    </div>
                                                    
                                                    <div class="align-items-center text-base ">
                                                        <p class="tag">
                                                            <input type="checkbox" name="phone" id="phone"
                                                                   v-model="query.phone">
                                                            <label class="pl-1 py-0 my-0" for="phone">PHONE</label>
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="dropdown-divider py-0 my-0"></div>
                                                <div class="col-12 pl-2 d-inline-flex">
                                                    <p class="pt-1">
                                                        <button type="button" id="asce" @click="sort('asc')"
                                                                class=" btn btn-sm btn-primary font-small font-weight-normal stock-order">
                                                            Asc
                                                        </button>
                                                    </p>
                                                    <p class="pt-1 pl-3">
                                                        <button type="button" id="desc" @click="sort('desc')"
                                                                class=" btn btn-sm btn-light-secondary font-small font-weight-normal stock-order">
                                                            Desc
                                                        </button>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 ">
                                <thead>
                                <tr>
                                    <th class="text-truncate">Name</th>
                                    <th class="">Address</th>
                                    <th class="">Email</th>
                                    <th class="">Phone</th>
                                    <th class=" text-center">Channel</th>
                                    <th></th>
                                </tr>
                                </thead>
                                <tbody >
                                <tr v-for="customer in customers.data" >
                                    <td class="text-truncate" >
                                        {{ customer.name }}
                                    </td>
                                    <td class="">
                                                <span class="d-inline-block text-truncate" data-placement="bottom" :data-toggle="'address'+customer.id"
                                                    @click="showTooltipaddress(customer.id)" data-container="body"
                                                    type="button" data-html="true" href="#" id="login">
                                                <span class=" border-gray text-truncate d-inline-block">
                                                    <div class="underline-dotted">
                                                {{
                                                (customer ? customer.address1_2 : '') +
                                                (customer.house_number ? customer.house_number : '') +
                                                (customer.city ? ", " +customer.city : '') +
                                                (customer.country ? ", " + customer.country : '') +
                                                (customer.postcode ? ", " + customer.postcode : '')                  
                                                    }}
                                                    </div>
                                                </span>
                                                </span>
                                        <div class="container">
                                            <div :id="'popover-content-address'+customer.id" class="d-none">
                                                <div class="row custom-popover popover-max">
                                                    <div class="col-12 px-2">
                                                        <span v-for="order in customer.order">
                                                          <span v-if="order.billing_address_1_2 || order.billing_address_1 || order.billing_address_2">
                                                        <span class="font-weight-bold h5 mb-1 small">
                                                            Biling Address
                                                        </span>
                                                        <p class="py-0 mb-0 small" >
                                                           {{
                                                                (order.billing_address_1_2 ? order.billing_address_1_2 : '') +
                                                                (order.billing_address_1 ? order.billing_address_1 : '') +
                                                                (order.billing_address_2 ? order.billing_address_2 : '') +
                                                                (order.billing_city ? ", " +order.billing_city : '') +
                                                                (order.billing_country ? ", " +order.billing_country : '') +
                                                                (order.billing_postcode ? ", " +order.billing_postcode : '')
                                                            }}
                                                        </p>
                                                        </span>
                                                        <span>
                                                        <span class="font-weight-bold h5 mb-1 small">
                                                            Shipping Address
                                                        </span>
                                                        <p class="py-0 mb-0 small">
                                                           {{
                                                                (order.shipping_address_1_2 ? order.shipping_address_1_2 : '') +
                                                                (order.shipping_address_1 ? order.shipping_address_1 : '') +
                                                                (order.shipping_address_2 ? order.shipping_address_2 : '') +
                                                                (order.shipping_address_city ? ", " +order.shipping_address_city : '') +
                                                                (order.shipping_address_county ? ", " +order.shipping_address_county : '') +
                                                                (order.shipping_address_postcode ? ", " +order.shipping_address_postcode : '')
                                                            }}
                                                        </p>
                                                        </span>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                        <td>
                                            <span class="row">
                                            <i class='bx bx-envelope'></i>{{customer.email}}
                                            </span>
                                            </td>
                                        <td><span class="row">
                                            <i class='bx bx-phone' v-if="customer.phone>0" ></i>{{customer.phone}}
                                            </span>
                                            </td>
                                        <td class="text-center">
                                        <span
                                           v-if="customer.channel.name == 'Ejogga' || customer.channel.name == 'Gogroopie' || customer.channel.name == 'Groupon	' || customer.channel.name == 'Wowcher' ||
                                           customer.channel.name == 'Xstreamgym' || customer.channel.name == 'Amazon'"
                                           class="badge badge-light-success badge-pill text-right ml-1">
                                              {{ customer.channel ? customer.channel.name : '' }}
                                                     <!-- {{ order.order_status }} -->
                                        </span>
                                        </td>
                                        <td class="text-right pr-5">
                                            <span  aria-expanded="false"
                                                    class="collapse-icon clap"
                                                    data-toggle="collapse"
                                                    role="button">
                                                </span>
                                                <div class="d-inline-block col-md-2 col-4 custom-padding-right">
                                                    <div class="dropdow dropleft">
                                                <span id="dropdownMenuButton"
                                                    aria-expanded="false" aria-haspopup="true"
                                                    class="badge-circle circle-color badge-circle-light-secondary ml-2 threedots12"
                                                    data-toggle="dropdown">
                                                    <i class='bx bx-dots-vertical-rounded lg:font-bold font-size-bx'></i>
                                                </span>
                                                <div aria-labelledby="dropdownMenuButton" class="dropdown-menu">
                                                    <div class="container">
                                                            <div class="col-12">
                                                                <a class="view1" :href="route('customers.show',customer.id)">
                                                                    <i class="bx bx-show font-medium-1 align-items-center mx-1"> </i><h6 class="view" >View</h6>
                                                                </a>
                                                            </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> 
                                      </td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked"
                               @deleteitem="deleteItem"></ConfirmatiomModal>
            <div class="col-12 ">
                <pagination :links="customers.links" class="float-right"></pagination>
            </div>
        </div>
    </admin-layout>
</template>


<script>
import moment from 'moment';
import AdminLayout from "../../Layouts/AdminLayout";
import Button from "../../Jetstream/Button"
import Pagination from "../../admin/Pagination";
import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";

export default {

    name: "index",
    props: ['customers', 'params'],
    components: {
        Button,
        AdminLayout,
        Pagination,
        ConfirmatiomModal,
    },

    data() {
        return {
            query: {
                query: '',
                id: false,
                name: false,
                enable: false,
                ejogga: false,
                wowchar: false,
                gogroopie: false,
                xstreamgym: false,
                groupon: false,
                amazon: false,
                disable: false,
                direction: null
            },
            sweetAlert: false,
            itemId: '',
            searchItem: false
        }
    },

    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Customer";
        console.log(this.customers , 'fraz')
    },

    mounted() {
        if (this.params) {
            Object.assign(this.query, this.params);
        }
    },

    methods: {
        updatePhone(phone) {
            if (!phone.startsWith("0")) {
                return '0' + phone;
            }
        },
        formatDate(date) {
            return moment(date).format('DD/MM/YYYY')
        },
        resetQuery() {
            this.query = {}
            this.loadData()
        },
        Clicked() {
            this.sweetAlert = false
        },
        deleteItem() {
            this.sweetAlert = false
            this.$inertia.delete(`/customers/${this.itemId}`)
        },
        confirmDelete(id) {
            this.sweetAlert = true;
            this.itemId = id;
        },
        stopPropagation(e) {
            e.stopPropagation();
        },
        resetSort(e) {
            this.query = {};
            this.query.direction = '';
            this.query.id = '';
            this.query.name = '';
            this.query.enable = '';
            this.query.disable = '';
            this.loadData();
        },
        resetFilter() {
            this.query = {};
            this.query.id = '';
            this.query.name = '';
            this.query.direction = '';
            this.query.enable = '';
            this.query.disable = '';
            this.loadData();
        },
        search() {
            this.searchItem = true;
            this.loadData()
        },
        filter() {
            this.loadData();
        },
        sort(direction) {
            this.query.direction = direction;
            this.loadData();
        },
        loadData() {
            let query = {};
            for (let item in this.query) {
                if (this.query[item]) {
                    Object.assign(query, {[item]: this.query[item]})
                }
            }
            this.$inertia.visit(route('customers.index'), {
                method: 'get',
                data: {
                    ...query
                }
            })
        },
        showTooltipaddress(id) {
            if (this.id == null) {
                this.id = id;
                $("[data-toggle=address" + id +  "]").popover({
                    html: true,
                    content: function () {
                        return $('#popover-content-address' + id).html();
                    }
                });
                $("[data-toggle=address" + id +  "]").popover('show')
            } else if (this.id == id) {
                $("[data-toggle=address" + this.id +  "]").popover('dispose');
                this.id = null;
            } else {
                $("[data-toggle=address" + this.id +  "]").popover('dispose');
                this.id = id;
                $("[data-toggle=address" + id +  "]").popover({
                    html: true,
                    content: function () {
                        return $('#popover-content-address' + id).html();
                    }
                });
                $("[data-toggle=address" + id +  "]").popover('show')
            }
        },
         hideTooltipaddress(id) {
            $("[data-toggle=address" + this.id +   "]").popover('dispose');
            this.id = null;
        },
    }
}
</script>

<style scoped>

.action {
    margin-right: 4px !important;
}

.card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
}

.card-one {
    border: 1px solid #d2d6dc;
    border-bottom: 0px;
}

table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
}

.custom-dropdown {
    margin-top: 0.5rem !important;
}
    .font-size-bx{
       font-size: 29px;
    }
    .circle-color{
        background-color: white;
    }
    .bx-envelope{
        margin-right: 9px;
    }
    .view{
    margin-top: -19px;
    margin-left: 36px;
    }
    .view1{
    margin-top: 9px;
    margin-left: -27px;
    }
@media (max-width: 575.98px) {

    .filter-container {
        width: 100% !important;
        padding-right: 22px !important;
        padding-left: 11px !important;
    }

    .filter-dropdown {
        width: 100% !important;
        padding-right: 0px !important;
        padding-left: 11px !important;
    }

    .sort-dropdown {
        width: 100% !important;
        padding-left: 11px !important;
        padding-right: 0px !important;
        padding-top: 15px !important;
    }

}
</style>
