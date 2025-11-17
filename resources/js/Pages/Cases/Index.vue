<template>
    <admin-layout>
        <div class="col-12 px-0">
            <div class="col form-group p-0">
                <inertia-link :href="route('cases.create')" class="btn btn-primary" data-repeater-create="">
                    Add Case
                </inertia-link>
            </div>
        </div>
        <div class="row pb-2" id="table-hover-row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="">
                            <div class="tabbable-responsive">
                                <div class="tabbable">
                                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" id="first-tab" data-toggle="tab" href="#first"
                                               role="tab" aria-controls="first" aria-selected="true">Open</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="second-tab" data-toggle="tab" href="#second"
                                               role="tab" aria-controls="second" aria-selected="false">In Progress</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" id="third-tab" data-toggle="tab" href="#third"
                                               role="tab" aria-controls="third" aria-selected="false">Closed</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="first" role="tabpanel"
                                     aria-labelledby="first-tab">
                                    <div class="row" id="table-hover">

                                        <div class="col-12 px-3 pb-0 mb-0" v-if="openCases.data.length>0">
                                            <div class="card mb-1">
                                                <div class="card-content">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover mb-0">
                                                            <thead>
                                                            <tr>
                                                                <th class="supplier-name">Case#</th>
                                                                <th class="">channel</th>
                                                                <th class="">Customer</th>
                                                                <th class="">Order#</th>
                                                                <th class="">Tracking#</th>
                                                                <th class="">priority</th>
                                                                <th class="">status</th>
                                                                <th class=""></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr v-for="open in openCases.data">
                                                                <td class="text-truncate">{{ open.case_number }}</td>
                                                                <td class="text-truncate">
                                                                    {{ open.channel ? open.channel.name: '' }}
                                                                </td>
                                                                <td class="text-truncate">
                                                                    {{ open.order?open.order.customer?open.order.customer.name: '':'' }}
                                                                </td>
                                                                <td class="text-truncate">{{
                                                                        open.order?open.order.order_number:''
                                                                    }}
                                                                </td>
                                                                <td class="text-truncate">{{
                                                                        open?open.tracking_number:''
                                                                    }}
                                                                </td>
                                                                <td class="text-truncate">{{ open.priority }}</td>
                                                                <td class="text-truncate">{{ open.status }}</td>
                                                                <td class="text-right py-0 my-0 truncate custom-padding-right">
                                                                    <span class="d-inline-flex align-items-center">
                                                                      <inertia-link :href="route('cases.show', open.id)">
                                                                        <span
                                                                            class="badge-circle badge-circle-light-secondary action">
                                                                           <i class="bx bxs-show font-medium-1 align-items-center text-center">
                                                                           </i>
                                                                        </span>
                                                                      </inertia-link>
                                                                    </span>
                                                                    <button v-on:click="confirmDelete(open.id)">
                                                                        <span
                                                                            class="badge-circle badge-circle-light-secondary ml-1/6">
                                                                            <i class="bx bx-trash font-medium-1 text-left"></i>
                                                                        </span>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row pt-1 pl-5" style="margin-left :1px " v-else>
                                            <p>You do not have any open cases yet!</p>
                                        </div>
                                        <div class="col-12">
                                            <pagination :links="openCases.links"
                                                        class="float-right openCases"></pagination>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="second" role="tabpanel" aria-labelledby="second-tab">
                                    <div class="col-12 px-1 pb-0 mb-0">
                                        <div class="col-12 px-1 pb-0 mb-0" v-if="inprogressCases.data.length>0">
                                            <div class="card mb-1">
                                                <div class="card-content">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover mb-0">
                                                            <thead>
                                                            <tr>
                                                                <th class="supplier-name">Case#</th>
                                                                <th class="">channel</th>
                                                                <th class="">Customer</th>
                                                                <th class="">Order#</th>
                                                                <th class="">Tracking#</th>
                                                                <th class="">priority</th>
                                                                <th class="">status</th>
                                                                <th class=""></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr v-for="progress in inprogressCases.data">
                                                                <td class="text-truncate">{{
                                                                        progress.case_number
                                                                    }}
                                                                </td>
                                                                <td class="text-truncate" v-if="progress.channel">
                                                                    {{ progress.channel?progress.channel.name:'' }}
                                                                </td>
                                                                <td class="text-truncate" v-else>
                                                                </td>
                                                                <td class="text-truncate" v-if="progress.order">
                                                                    {{ progress.order.customer?progress.order.customer.name:'' }}
                                                                </td>
                                                                <td class="text-truncate" v-else>
                                                                </td>
                                                                <td class="text-truncate" v-if="progress.order">{{
                                                                        progress.order?progress.order.order_number:''
                                                                    }}
                                                                </td>
                                                                <td class="text-truncate" v-else>
                                                                </td>
                                                                <td class="text-truncate">{{
                                                                        progress?progress.tracking_number:''
                                                                    }}
                                                                </td>
                                                                <td class="text-truncate">{{ progress?progress.priority:'' }}</td>
                                                                <td class="text-truncate">{{ progress?progress.status:'' }}</td>
                                                                <td class="text-right py-0 my-0 truncate custom-padding-right">
                                                                    <span class="d-inline-flex align-items-center">
                                                                      <inertia-link
                                                                          :href="route('cases.show',progress.id)">
                                                                        <span
                                                                            class="badge-circle badge-circle-light-secondary action">
                                                                           <i class="bx bxs-show font-medium-1 align-items-center text-center">
                                                                           </i>
                                                                        </span>
                                                                      </inertia-link>
                                                                    </span>
                                                                    <button v-on:click="confirmDelete(progress.id)">
                                                                        <span
                                                                            class="badge-circle badge-circle-light-secondary ml-1/6">
                                                                            <i class="bx bx-trash font-medium-1 text-left"></i>
                                                                        </span>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row pt-1 pl-3" v-else>
                                            <p>You do not have any open cases yet!</p>
                                        </div>
                                        <div class="col-12 mr-5">
                                            <pagination :links="inprogressCases.links" class="float-right"></pagination>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="third" role="tabpanel" aria-labelledby="third-tab">
                                    <div class="col-12 px-1 pb-0 mb-0">

                                        <div class="col-12 px-1 pb-0 mb-0" v-if="closedCases.data.length>0">
                                            <div class="card mb-1">
                                                <div class="card-content">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover mb-0">
                                                            <thead>
                                                            <tr>
                                                                <th class="supplier-name">Cases#</th>
                                                                <th class="">channel</th>
                                                                <th class="">Customer</th>
                                                                <th class="">Order#</th>
                                                                <th class="">Tracking#</th>
                                                                <th class="">priority</th>
                                                                <th class="">status</th>
                                                                <th class=""></th>
                                                            </tr>
                                                            </thead>
                                                            <tbody>
                                                            <tr v-for="closed in closedCases.data">
                                                                <td class="text-truncate">{{ closed.case_number }}</td>
                                                                <td class="text-truncate" v-if="closed.channel">
                                                                    {{ closed.channel?closed.channel.name:'' }}
                                                                </td>
                                                                <td class="text-truncate" v-else>
                                                                </td>
                                                                <td class="text-truncate" v-if="closed.order">
                                                                    {{ closed.order.customer?closed.order.customer.name:'' }}
                                                                </td>
                                                                <td class="text-truncate" v-else>
                                                                </td>
                                                                <td class="text-truncate" v-if="closed.order">{{
                                                                        closed.order? closed.order.order_number:''
                                                                    }}
                                                                </td>
                                                                <td class="text-truncate" v-else>
                                                                </td>
                                                                <td class="text-truncate">{{
                                                                        closed?closed.tracking_number:''
                                                                    }}
                                                                </td>
                                                                <td class="text-truncate">{{ closed?closed.priority:'' }}</td>
                                                                <td class="text-truncate">{{ closed?closed.status:'' }}</td>
                                                                <td class="text-right py-0 my-0 truncate custom-padding-right">
                                                                    <span class="d-inline-flex align-items-center">
                                                                          <inertia-link
                                                                              :href="route('cases.show',closed.id)">
                                                                            <span
                                                                                class="badge-circle badge-circle-light-secondary action">
                                                                               <i class="bx bxs-show font-medium-1 align-items-center text-center">
                                                                               </i>
                                                                            </span>
                                                                           </inertia-link>
                                                                    </span>
                                                                    <button v-on:click="confirmDelete(closed.id)">
                                                                        <span
                                                                            class="badge-circle badge-circle-light-secondary ml-1/6">
                                                                            <i class="bx bx-trash font-medium-1 text-left"></i>
                                                                        </span>
                                                                    </button>
                                                                </td>
                                                            </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row pt-1 pl-3" v-else>
                                            <p>You do not have any open cases yet!</p>
                                        </div>
                                        <div class="col-12 mr-5">
                                            <pagination :links="closedCases.links" class="float-right"></pagination>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked"
                               @deleteitem="deleteItem"></ConfirmatiomModal>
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
    props: ['openCases', 'closedCases', 'inprogressCases', 'params'],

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
                disable: false,
                direction: null
            },
            sweetAlert: false,
            itemId: '',
            searchItem: false
        }
    },
    beforeMount() {
        document.title = process.env.MIX_APP_NAME + " - Cases"
    },
    mounted() {
        if (this.params) {
            let params = Object.keys(this.params);
            for (let i of params) {
                Object.assign(this.query, {[i]: this.params[i]});
            }
        }
    },
    methods: {
        Clicked() {
            this.sweetAlert = false
        },
        deleteItem() {
            this.sweetAlert = false
            this.$inertia.delete(`/erp/cases/${this.itemId}`)
        },
        confirmDelete(id) {
            this.sweetAlert = true;
            this.itemId = id;
        },
        resetQuery() {
            this.query = {}
            this.loadData()
        },
        stopPropagation(e) {
            e.stopPropagation();
        },
        search() {
            this.searchItem = true;
            this.loadData()
        },
    }
}
</script>

<style scoped>
.openCases {
    margin-right: 30px;
}

.nav-link {
    border-bottom: 1px solid #dee2e6 !important;
    padding: 20px;
}

.nav.nav-tabs .nav-item {
    padding-bottom: 0 !important;
}

.nav-item {
    padding-bottom: 10px !important;
}

.nav.nav-tabs .nav-item, .nav.nav-pills .nav-item {
    margin-right: 0 !important;
}

.nav.nav-tabs .nav-item .nav-link, .nav.nav-pills .nav-item .nav-link {
    border-radius: 0 !important;
}

.nav.nav-tabs .nav-item .nav-link.active, .nav.nav-pills .nav-item .nav-link.active {
    box-shadow: none;
    border-bottom: 0 !important;
    border-bottom: 1px solid #dee2e6 !important;
    /* border-top: 1px solid #dee2e6 !important; */
    border-right: 1px solid #dee2e6 !important;
    /* border-left: 1px solid #dee2e6 !important; */
}

.nav-tabs .nav-link.active, .nav-tabs .nav-item.show .nav-link {
    background-color: #FFFFFF !important;
    color: black !important;
    font-weight: 900;
}

.tabbable {
    background-color: #F2F4F4;
}
</style>
