<template>
  <admin-layout>
    <div class="col-12 px-0">
      <h4>Employee Salary History</h4>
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
                      <div class="
                          input-group
                          form-group
                          d-flex
                          position-relative
                          mt-1
                          px-2
                          pr-md-0
                        ">
                        <input type="text" class="form-control border-light-gray btn-height" placeholder="Search..."
                          aria-label="Search" aria-describedby="basic-addon2" v-model="query.query" @change="search" />
                        <div class="input-group-append">
                          <button class="input-group-text search-btn" @change="search">
                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24"
                              fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                              stroke-linejoin="round" class="
                                feather feather-search feather-16
                                pb-0
                                mb-0
                                mt-0
                              ">
                              <circle cx="11" cy="11" r="8"></circle>
                              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            </svg>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="
                      actions
                      action-btns
                      d-flex
                      align-items-center
                      flex flex-wrap
                      filter-container
                      pl-1
                    ">
                    <div class="dropdown w-100 pr-1 sort-dropdown2">
                      <button class="btn border dropdown-toggle w-100" type="button" data-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        Sort
                      </button>
                      <div class="
                          dropdown-menu dropdown-menu-right
                          py-0
                          my-0
                          custom-dropdown
                        " aria-labelledby="" @click="stopPropagation">
                        <div class="col-12 pl-2 pt-1">
                          <div class="d-inline-flex w-100">
                            <h6 class="py-0 my-0">Sort</h6>
                            <span class="primary pl-20 ml-2 pointer" @click="resetSort">Reset</span>
                          </div>
                          <div class="text-base pt-1">
                            <p class="tag">
                              <input type="checkbox" name="name" id="name" v-model="query.name" />
                              <label class="pl-1 py-0 my-0" for="name">Name</label>
                            </p>
                            <p class="tag">
                              <input type="checkbox" name="working_days" id="working_days"
                                v-model="query.working_days" />
                              <label class="pl-1 py-0 my-0" for="working_days">Work Days</label>
                            </p>
                            <p class="tag">
                              <input type="checkbox" name="net_total" id="net_total" v-model="query.net_total" />
                              <label class="pl-1 py-0 my-0" for="net_total">Salary</label>
                            </p>
                            <p class="tag">
                              <input type="checkbox" name="amount" id="amount" v-model="query.amount" />
                              <label class="pl-1 py-0 my-0" for="amount">ADDIDITIONS</label>
                            </p>
                            <p class="tag">
                              <input type="checkbox" name="total_detuction" id="total_detuction"
                                v-model="query.total_detuction" />
                              <label class="pl-1 py-0 my-0" for="total_detuction">DEDUCTIONS</label>
                            </p>
                            <p class="tag">
                              <input type="checkbox" name="total_salary" id="total_salary"
                                v-model="query.total_salary" />
                              <label class="pl-1 py-0 my-0" for="total_salary">TOTAL SALARY</label>
                            </p>
                          </div>
                        </div>
                        <div class="dropdown-divider py-0 my-0"></div>
                        <div class="col-12 pl-2 d-inline-flex">
                          <p class="pt-1">
                            <button type="button" id="asce" @click="sort('asc')" class="
                                btn btn-sm btn-primary
                                font-small font-weight-normal
                                stock-order
                              ">
                              Asc
                            </button>
                          </p>
                          <p class="pt-1 pl-3">
                            <button type="button" id="desc" @click="sort('desc')" class="
                                btn btn-sm btn-light-secondary
                                font-small font-weight-normal
                                stock-order
                              ">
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
              <table class="table table-hover mb-0">
                <thead>
                  <tr>
                    <th class="">Name</th>
                    <th class="text-center text-truncate">Work Days</th>
                    <th class="text-right text-truncate">Salary</th>
                    <th class="text-right text-truncate">Addiditions</th>
                    <th class="text-right text-truncate">Deductions</th>
                    <th class="text-right text-truncate">Total Salary</th>
                    <th class=""></th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="salary in employeeSalary" :key="salary.id">
                    <td>{{ salary.employee.name }}</td>
                    <td class="text-center text-truncate">{{ salary.payroll.working_days}}</td>
                    <td class="text-right text-truncate"> {{ salary.net_total }}</td>
                    <td class="text-right text-truncate" id="tooltip-target-1">

                      {{
                      salary.adjustments[0]
                      ? salary.adjustments[0].amount
                      : "00.0"
                      }}
                    </td>
                    <td class="text-right text-truncate"> {{ salary.total_detuction }} </td>
                    <td class="text-right text-truncate">
                      {{ salary.employee.total_salary}}
                    </td>
                    <td class="text-right py-0 my-0 custom-padding-right ">
                      <div class="btn-group dropright float-right mr-5">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="
                            mt-0
                            bi bi-three-dots
                            DotsYaxis
                            dropdown-toggle
                          " viewBox="0 0 16 16" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                          <path
                            d="M3 9.5a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3zm5 0a1.5 1.5 0 1 1 0-3 1.5 1.5 0 0 1 0 3z" />
                        </svg>
                        <div class="dropdown-menu">
                          <div class="col-12 p-0">
                            <span class="d-flex flex-col">
                              <a>
                                <button type="button" class="modalBtn access mt-2" data-toggle="modal" @click="viewPayroll(index)"
                                  data-target="#viewModel" data-whatever="@mdo">
                                  <span class="font-medium"> <i class="
                                      bx bx-show
                                       mr-1 ml-1
                                    "></i>View</span>
                                </button>
                              </a>
                              <a>
                                <button type="button" class="modalBtn access mt-1" data-toggle="modal"
                                  data-target="#payslipModal" data-whatever="@mdo">
                                  <span class="font-medium"> <i class="
                                      bx bx-edit
                                       mr-1 ml-1
                                    "></i>Edit</span>
                                </button>
                              </a>
                              <a>
                                <button type="button" class="modalBtn access mt-2 mb-2" data-toggle="modal"
                                  data-whatever="@mdo" v-on:click="confirmDelete(salary.id)">
                                  <span class="font-medium"> <i class="
                                      bx bx-trash 
                                       mr-1 ml-1
                                    "></i>Delete</span>

                                </button>
                              </a>
                            </span>
                          </div>
                        </div>
                      </div>
                       <section id="basic-horizontal-layouts">
                      <div class="card-content">
                        <div>
                          <div class="row mt-0 ml-1">
                            <div class="modal fade" id="viewModel" tabindex="-1" role="dialog"
                              aria-labelledby="exampleModalLabel" aria-hidden="true">
                              <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                  <div>
                                    <button type="button" class="close float-right mr-1 mt-1" data-dismiss="modal"
                                      aria-label="Close">
                                      <span aria-hidden="true">&times;</span>
                                    </button>
                                  </div>
                                  <h5 class="font-weight-bold mt-2 text-center">
                                    View Payroll Item
                                  </h5>
                                  <p class="text-center">
                                    View Payroll Item
                                  </p>
                                  <div class="modal-body">
                                    <div class="row">
                                      <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="mt-1 ml-1">Name</div>
                                        <div class="mt-1 ml-1 font-weight-light">{{ salary.employee.name }}</div>

                                        <div class="mt-1 ml-1">Currency</div>
                                        <div class="mt-1 ml-1 font-weight-light">PKR</div>
                                        <div class="mt-1 ml-1">Status</div>
                                        <div class="mt-1 ml-1 font-weight-light">Paid</div>
                                      </div>
                                      <div class="col-lg-6 col-md-6 col-sm-6">
                                        <div class="mt-1">Salary</div>
                                        <div class="mt-1 font-weight-light">{{salary.net_total}}</div>
                                        <div class="mt-1">Working Days</div>
                                        <div class="mt-1 font-weight-light">{{ salary.payroll.working_days}}</div>
                                      </div>
                                    </div>
                                    <h5 class="font-weight-bold mt-3 ml-1">
                                      Additions/Deductions
                                    </h5>
                                    <table class="table">
                                      <thead>
                                        <tr>
                                          <th>Description</th>
                                          <th class="text-right">Value</th>
                                          <th>Type</th>
                                        </tr>
                                      </thead>
                                      <tbody>
                                        <tr>
                                          <th>Bonus</th>
                                          <td class="text-right">1000</td>
                                          <td>Addition</td>
                                        </tr>
                                      </tbody>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </section>
                    </td>
                   
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
      <section id="basic-horizontal-layouts">
        <div class="card-content">
          <div>
            <div class="row mt-0 ml-1">
              <div class="modal fade" id="additionModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">
                        Adjustment
                      </h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <form @submit.prevent="submit" class="form form-horizontal">
                      <div class="modal-body">
                        <div class="form-group">
                          <label for="amount" class="col-form-label">Amount:</label>
                          <input type="text" id="amount" v-model="form.amount" class="form-control" name="from" />
                        </div>
                        <div class="form-group">
                          <label for="reason" class="col-form-label">Reason:</label>
                          <textarea class="form-control" id="reason" v-model="form.reason"
                            placeholder="reason"></textarea>
                        </div>
                        <div class="form-check">
                          <input type="checkbox" class="form-check-input" id="deduction" v-model="form.deduction" />
                          <label class="form-check-label" for="deduction">Deduction</label>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <div class="col-sm-11 d-flex justify-content-start px-0">
                          <button type="submit" class="btn btn-primary mb-1">
                            Save
                          </button>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <section id="basic-horizontal-layouts">
        <div class="card-content" id="addItems">
          <div>
            <div class="row mt-0 ml-1">
              <div class="modal fade" id="payslipModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog" role="document">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="exampleModalLabel">
                        Payslip
                      </h5>
                      <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <span>hello</span>
                    </div>
                    <div class="modal-footer">
                      <div class="col-sm-11 d-flex justify-content-start px-0">
                        <button type="submit" class="btn btn-primary mr-1 mb-1">
                          Save
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>


      <ConfirmatiomModal v-if="sweetAlert" :sweetAlert="sweetAlert" @clicked="Clicked" @deleteitem="deleteItem">
      </ConfirmatiomModal>
      <!--            <div class="col-12 ">-->
      <!--                <pagination :links="companies.links" class="float-right"></pagination>-->
      <!--            </div>-->
    </div>
  </admin-layout>
</template>

<script>
  import moment from "moment";
  import AdminLayout from "../../Layouts/AdminLayout";
  import Button from "../../Jetstream/Button";
  import { useForm } from "@inertiajs/inertia-vue3";
  import Pagination from "../../admin/Pagination";
  import ConfirmatiomModal from "../SweetAlert/ConfirmatiomModal";

  export default {
    name: "Index",
    props: ["employeeSalary", "params"],
    components: {
      Button,
      AdminLayout,
      Pagination,
      ConfirmatiomModal,
    },
    setup() {
      const form = useForm({
        id: "",
        amount: "",
        reason: "",
        deduction: "",
      });
      return { form };
    },
    data() {
      return {
        query: {
          query: "",
          id: false,
          name: false,
          type: null,
          enable: false,
          disable: false,
          direction: null,
        },
        sweetAlert: false,
        itemId: "",
        searchItem: false,
        modalIndex: 0,
      };
    },

    beforeMount() {
      document.title = process.env.MIX_APP_NAME + " - Create Module";
    },
    mounted() {
      if (this.params) {
        Object.assign(this.query, this.params);
      }
    },
    methods: {
      submit() {
        if (this.update) {
          this.form.post(route("salaries.update"));
        } else {
          this.form.post("/erp/adjustment-store");
          $("#additionModel").modal("hide");
        }
      },
        viewPayroll(index) {
        this.modalIndex = index;
        $("#empDetailModal").modal("show");
      },
      resetQuery() {
        this.query = {};
        this.loadData();
      },
      addition(id) {
        this.form.id = id;
      },
      Clicked() {
        this.sweetAlert = false;
      },
      deleteItem() {
        this.sweetAlert = false;
        this.$inertia.delete(`/erp/salary/delete/${this.itemId}`);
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
        this.query.direction = "";
        this.query.id = "";
        this.query.name = "";
        this.query.enable = "";
        this.query.disable = "";
        this.loadData();
      },
      resetFilter() {
        this.query = {};
        this.query.id = "";
        this.query.name = "";
        this.query.direction = "";
        this.query.enable = "";
        this.query.disable = "";
        this.loadData();
      },

      search() {
        this.searchItem = true;
        this.query.type = this.type;
        this.loadData();
      },
      filter() {
        this.loadData();
      },
      sort(direction) {
        this.query.direction = direction;
        this.loadData();
      },

      formatDate(created_at) {
        return moment(created_at).format("DD/MM/YYYY");
      },
      loadData() {
        let query = {};
        for (let item in this.query) {
          if (this.query[item]) {
            Object.assign(query, { [item]: this.query[item] });
          }
        }
        this.$inertia.visit(route("salaries.index"), {
          method: "get",
          data: {
            ...query,
          },
        });
      },

      showTooltip(id) {
        if (this.id == null) {
          this.id = id;
          $("[data-toggle=" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-" + id).html();
            },
          });
          $("[data-toggle=" + id + "]").popover("show");
        } else if (this.id == id) {
          $("[data-toggle=" + this.id + "]").popover("dispose");
          this.id = null;
        } else {
          $("[data-toggle=" + this.id + "]").popover("dispose");
          this.id = id;
          $("[data-toggle=" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-" + id).html();
            },
          });
          $("[data-toggle=" + id + "]").popover("show");
        }
      },
      showTooltip1(id) {
        if (this.id == null) {
          this.id = id;
          $("[data-toggle=deduction" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-deduction" + id).html();
            },
          });
          $("[data-toggle=deduction" + id + "]").popover("show");
        } else if (this.id == id) {
          $("[data-toggle=deduction" + this.id + "]").popover("dispose");
          this.id = null;
        } else {
          $("[data-toggle=deduction" + this.id + "]").popover("dispose");
          this.id = id;
          $("[data-toggle=deduction" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-deduction" + id).html();
            },
          });
          $("[data-toggle=deduction" + id + "]").popover("show");
        }
      },
      showTooltip2(id) {
        if (this.id == null) {
          this.id = id;
          $("[data-toggle=employee" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-employee" + id).html();
            },
          });
          $("[data-toggle=employee" + id + "]").popover("show");
        } else if (this.id == id) {
          $("[data-toggle=employee" + this.id + "]").popover("dispose");
          this.id = null;
        } else {
          $("[data-toggle=employee" + this.id + "]").popover("dispose");
          this.id = id;
          $("[data-toggle=employee" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-employee" + id).html();
            },
          });
          $("[data-toggle=employee" + id + "]").popover("show");
        }
      },
      showTooltip3(id) {
        if (this.id == null) {
          this.id = id;
          $("[data-toggle=addition" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-addition" + id).html();
            },
          });
          $("[data-toggle=addition" + id + "]").popover("show");
        } else if (this.id == id) {
          $("[data-toggle=addition" + this.id + "]").popover("dispose");
          this.id = null;
        } else {
          $("[data-toggle=addition" + this.id + "]").popover("dispose");
          this.id = id;
          $("[data-toggle=addition" + id + "]").popover({
            html: true,
            content: function () {
              return $("#popover-content-addition" + id).html();
            },
          });
          $("[data-toggle=addition" + id + "]").popover("show");
        }
      },
      hideTooltip(id) {
        $("[data-toggle=" + this.id + "]").popover("dispose");
        this.id = null;
      },
      hideTooltip1(id) {
        $("[data-toggle=deduction" + this.id + "]").popover("dispose");
        this.id = null;
      },
      hideTooltip2(id) {
        $("[data-toggle=employee" + this.id + "]").popover("dispose");
        this.id = null;
      },
      hideTooltip3(id) {
        $("[data-toggle=addition" + this.id + "]").popover("dispose");
        this.id = null;
      },
    },
  };
</script>

<style scoped>
  .custom-padding {
    padding-left: 24px;
  }

  .custom-padding-right {
    padding-right: 24px;
  }

  .action {
    margin-right: 4px !important;
    margin-bottom: 10px !important;
    margin-top: 10px !important;
  }

  .card {
    border: 1px solid #d2d6dc;
    border-radius: 0px !important;
  }

  .card-one {
    border: 1px solid #d2d6dc;
    border-bottom: 0px;
  }

  .DotsYaxis {
    transform: rotate(90deg);
  }

  table thead th {
    vertical-align: bottom;
    border-bottom: 1px solid #d2d6dc;
  }

  .custom-dropdown {
    margin-top: 0.5rem !important;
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