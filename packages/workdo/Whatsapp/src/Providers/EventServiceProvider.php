<?php

namespace Workdo\Whatsapp\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as Provider;
use App\Events\CompanySettingEvent;
use App\Events\CompanySettingMenuEvent;
use Workdo\Whatsapp\Listeners\CompanySettingListener;
use Workdo\Whatsapp\Listeners\CompanySettingMenuListener;
use App\Events\CreatePaymentInvoice;
use App\Events\PaymentDestroyInvoice;
use App\Events\SentInvoice;
use App\Events\SentProposal;
use App\Events\StatusChangeProposal;
use Workdo\AamarPay\Events\AamarPaymentStatus;
use Workdo\Coingate\Events\CoingatePaymentStatus;
use Workdo\Flutterwave\Events\FlutterwavePaymentStatus;
use Workdo\Iyzipay\Events\IyzipayPaymentStatus;
use Workdo\Mercado\Events\MercadoPaymentStatus;
use Workdo\Mollie\Events\MolliePaymentStatus;
use Workdo\Payfast\Events\PayfastPaymentStatus;
use Workdo\Paypal\Events\PaypalPaymentStatus;
use Workdo\Paystack\Events\PaystackPaymentStatus;
use Workdo\PayTab\Events\PaytabPaymentStatus;
use Workdo\Paytm\Events\PaytmPaymentStatus;
use Workdo\PayTR\Events\PaytrPaymentStatus;
use Workdo\Razorpay\Events\RazorpayPaymentStatus;
use Workdo\Skrill\Events\SkrillPaymentStatus;
use Workdo\SSPay\Events\SSpayPaymentStatus;
use Workdo\Stripe\Events\StripePaymentStatus;
use Workdo\Toyyibpay\Events\ToyyibpayPaymentStatus;
use Workdo\Whatsapp\Listeners\CompanyPaymentLis;
use Workdo\Whatsapp\Listeners\CreatePaymentInvoiceLis;
use Workdo\Whatsapp\Listeners\StatusChangeProposalLis;
use Workdo\YooKassa\Events\YooKassaPaymentStatus;
use Workdo\Paddle\Events\PaddlePaymentStatus;
use Workdo\Midtrans\Events\MidtransPaymentStatus;
use Workdo\Xendit\Events\XenditPaymentStatus;
use Workdo\Tap\Events\TapPaymentStatus;
use Workdo\Khalti\Events\KhaltiPaymentStatus;
use Workdo\PhonePe\Events\PhonePePaymentStatus;
use Workdo\AuthorizeNet\Events\AuthorizeNetStatus;
use Workdo\PayHere\Events\PayHerePaymentStatus;
use Workdo\PaiementPro\Events\PaiementProPaymentStatus;
use Workdo\Fedapay\Events\FedapayPaymentStatus;
use Workdo\CinetPay\Events\CinetPayPaymentStatus;
use Workdo\Nepalste\Events\NepalstePaymentStatus;
use Workdo\SenangPay\Events\SenangPayPaymentStatus;
use Workdo\CyberSource\Events\CybersourceStatus;
use Workdo\Ozow\Events\OzowPaymentStatus;
use Workdo\TwoCheckout\Events\TwoCheckoutPaymentStatus;
use Workdo\Easebuzz\Events\EasebuzzPaymentStatus;
use Workdo\Cashfree\Events\CashfreePaymentStatus;
use Workdo\Benefit\Events\BenefitPaymentStatus;
use Workdo\Slack\Listeners\CreatePaymentRetainerLis;
use Workdo\Retainer\Events\CreatePaymentRetainer;
use Workdo\Retainer\Events\PaymentDestroyRetainer;
use Workdo\Rotas\Events\AddDayoff;
use Workdo\Appointment\Events\AppointmentStatus;
use Workdo\AgricultureManagement\Events\AssignActivityCultivation;
use App\Events\BankTransferPaymentStatus;
use Workdo\Holidayz\Events\ChangeHotelTheme;
use Workdo\ToDo\Events\CompleteToDo;
use Workdo\Recruitment\Events\ConvertToEmployee;
use Workdo\FixEquipment\Events\CreateAccessories;
use Workdo\School\Events\CreateAdmission;
use Workdo\AgricultureManagement\Events\CreateAgricultureActivities;
use Workdo\AgricultureManagement\Events\CreateAgricultureCrop;
use Workdo\AgricultureManagement\Events\CreateAgricultureCultivation;
use Workdo\AgricultureManagement\Events\CreateAgricultureCycles;
use Workdo\AgricultureManagement\Events\CreateAgricultureOffices;
use Workdo\AgricultureManagement\Events\CreateAgricultureProcess;
use Workdo\AgricultureManagement\Events\CreateAgricultureSeason;
use Workdo\AgricultureManagement\Events\CreateAgricultureServices;
use Workdo\AgricultureManagement\Events\CreateAgriculturefleet;
use Workdo\Hrm\Events\CreateAnnouncement;
use Workdo\VCard\Events\CreateAppointment;
use Workdo\Appointment\Events\CreateAppointments;
use Workdo\Performance\Events\CreateAppraisal;
use Workdo\Internalknowledge\Events\CreateArticle;
use Workdo\Assets\Events\CreateAssetDefective;
use Workdo\Assets\Events\CreateAssetDistribution;
use Workdo\Assets\Events\CreateAssetExtra;
use Workdo\FixEquipment\Events\CreateAsset;
use Workdo\Assets\Events\CreateAssets;
use Workdo\FixEquipment\Events\CreateAudit;
use Workdo\Rotas\Events\CreateAvailability;
use Workdo\Hrm\Events\CreateAward;
use Workdo\Account\Events\CreateBill;
use Workdo\LMS\Events\CreateBlog;
use Workdo\Internalknowledge\Events\CreateBook;
use Workdo\Holidayz\Events\CreateBookingCoupon;
use Workdo\Fleet\Events\CreateBooking;
use Workdo\Taskly\Events\CreateBug;
use Workdo\InnovationCenter\Events\CreateCategory;
use Workdo\InnovationCenter\Events\CreateChallenge;
use Workdo\ChildcareManagement\Events\CreateChild;
use Workdo\CleaningManagement\Events\CreateCleaningBooking;
use Workdo\CleaningManagement\Events\CreateCleaningInvoice;
use Workdo\CleaningManagement\Events\CreateCleaningTeam;
use Workdo\CMMS\Events\CreateCmmspos;
use Workdo\Commission\Events\CreateCommissionPlan;
use Workdo\Commission\Events\CreateCommissionReceipt;
use Workdo\Hrm\Events\CreateCompanyPolicy;
use Workdo\CMMS\Events\CreateComponent;
use Workdo\ConsignmentManagement\Events\CreateConsignment;
use Workdo\FixEquipment\Events\CreateConsumables;
use Workdo\VCard\Events\CreateContact;
use Workdo\Contract\Events\CreateContract;
use Workdo\LMS\Events\CreateCourse;
use Workdo\LMS\Events\CreateCourseOrder;
use Workdo\InnovationCenter\Events\CreateCreativity;
use Workdo\LMS\Events\CreateCustomPage;
use Workdo\Account\Events\CreateCustomer;
use Workdo\Lead\Events\CreateDeal;
use Workdo\HospitalManagement\Events\CreateDoctor;
use Workdo\Documents\Events\CreateDocuments;
use Workdo\Hrm\Events\CreateEvent;
use Workdo\Goal\Events\CreateFinacialGoal;
use Workdo\FixEquipment\Events\CreateComponent as CreateFixEquipComponent;
use Workdo\Fleet\Events\CreateFleetPayment;
use Workdo\FormBuilder\Events\CreateFormField;
use Workdo\FormBuilder\Events\CreateForm;
use Workdo\Fleet\Events\CreateFuel;
use Workdo\Performance\Events\CreateGoalTracking;
use Workdo\Hrm\Events\CreateHolidays;
use Workdo\HospitalManagement\Events\CreateHospitalAppointment;
use Workdo\HospitalManagement\Events\CreateHospitalMedicine;
use Workdo\Holidayz\Events\CreateHotelCustomer;
use Workdo\Holidayz\Events\CreateHotel;
use Workdo\Holidayz\Events\CreateHotelService;
use Workdo\Performance\Events\CreateIndicator;
use Workdo\ChildcareManagement\Events\CreateInquiry;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionList;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionRequest;
use Workdo\VehicleInspectionManagement\Events\CreateInspectionVehicle;
use Workdo\Fleet\Events\CreateInsurance;
use Workdo\Recruitment\Events\CreateInterviewSchedule;
use App\Events\CreateInvoice;
use Workdo\Recruitment\Events\CreateJobApplication;
use Workdo\Recruitment\Events\CreateJob;
use Workdo\DoubleEntry\Events\CreateJournalAccount;
use Workdo\Lead\Events\CreateLead;
use Workdo\FixEquipment\Events\CreateLicence;
use Workdo\CMMS\Events\CreateLocation;
use Workdo\MachineRepairManagement\Events\CreateMachine;
use Workdo\FixEquipment\Events\CreateMaintenance;
use Workdo\Fleet\Events\CreateMaintenances;
use Workdo\Sales\Events\CreateMeeting;
use Workdo\Taskly\Events\CreateMilestone;
use Workdo\Hrm\Events\CreateMonthlyPayslip;
use Workdo\Newspaper\Events\CreateNewspaperAds;
use Workdo\Newspaper\Events\CreateNewspaperAgent;
use Workdo\Newspaper\Events\CreateNewspaperDistributions;
use Workdo\Newspaper\Events\CreateNewspaperJournalistInfo;
use Workdo\Newspaper\Events\CreateNewspaperJournalist;
use Workdo\Newspaper\Events\CreateNewspaper;
use Workdo\Notes\Events\CreateNotes;
use Workdo\ChildcareManagement\Events\CreateParent;
use Workdo\CMMS\Events\CreatePart;
use Workdo\HospitalManagement\Events\CreatePatient;
use Workdo\Account\Events\CreatePayment;
use Workdo\TourTravelManagement\Events\CreatePersonDetail;
use Workdo\CMMS\Events\CreatePms;
use Workdo\Portfolio\Events\CreatePortfolio;
use Workdo\ConsignmentManagement\Events\CreateProduct;
use Workdo\Taskly\Events\CreateProject;
use Workdo\PropertyManagement\Events\CreatePropertyInvoice;
use Workdo\PropertyManagement\Events\CreateProperty;
use Workdo\PropertyManagement\Events\CreatePropertyUnit;
use App\Events\CreateProposal;
use Workdo\SupportTicket\Events\CreatePublicTicket;
use App\Events\CreatePurchase;
use Workdo\ConsignmentManagement\Events\CreatePurchaseOrder;
use Workdo\Sales\Events\CreateQuote;
use Workdo\Feedback\Events\CreateRating;
use Workdo\LMS\Events\CreateRatting;
use Workdo\MachineRepairManagement\Events\CreateRepairRequest;
use Workdo\Retainer\Events\CreateRetainer;
use Workdo\Account\Events\CreateRevenue;
use Workdo\Holidayz\Events\CreateRoomBooking;
use Workdo\Holidayz\Events\CreateRoomFacility;
use Workdo\Holidayz\Events\CreateRoom;
use Workdo\Rotas\Events\CreateRota;
use Workdo\ConsignmentManagement\Events\CreateSaleOrder;
use Workdo\Sales\Events\CreateSalesInvoice;
use Workdo\Sales\Events\CreateSalesOrder;
use Workdo\School\Events\CreateSchoolEmployee;
use Workdo\School\Events\CreateSchoolHomework;
use Workdo\School\Events\CreateSchoolParent;
use Workdo\School\Events\CreateSchoolStudent;
use Workdo\TourTravelManagement\Events\CreateSeason;
use Workdo\Spreadsheet\Events\CreateSpreadsheet;
use Workdo\School\Events\CreateSubject;
use Workdo\CMMS\Events\CreateSupplier;
use Workdo\Taskly\Events\CreateTaskComment;
use Workdo\Taskly\Events\CreateTask;
use Workdo\Feedback\Events\CreateTemplate;
use Workdo\PropertyManagement\Events\CreateTenant;
use Workdo\SupportTicket\Events\CreateTicket;
use Workdo\TimeTracker\Events\CreateTimeTracker;
use Workdo\Timesheet\Events\CreateTimesheet;
use Workdo\School\Events\CreateTimetable;
use Workdo\ToDo\Events\CreateToDo;
use Workdo\TourTravelManagement\Events\CreateTourBooking;
use Workdo\TourTravelManagement\Events\CreateTourBookingPayment;
use Workdo\TourTravelManagement\Events\CreateTourDetail;
use Workdo\TourTravelManagement\Events\CreateTourInquiry;
use Workdo\TourTravelManagement\Events\CreateTour;
use Workdo\Training\Events\CreateTrainer;
use Workdo\TourTravelManagement\Events\CreateTransportType;
use Workdo\Hrm\Events\CreateTrip;
use Workdo\Fleet\Events\CreateVehicle;
use Workdo\Account\Events\CreateVendor;
use Workdo\VisitorManagement\Events\CreateVisitReason;
use Workdo\VisitorManagement\Events\CreateVisitor;
use App\Events\CreateWarehouse;
use Workdo\WordpressWoocommerce\Events\CreateWoocommerceProduct;
use Workdo\Workflow\Events\CreateWorkflow;
use Workdo\CMMS\Events\CreateWorkorder;
use Workdo\CMMS\Events\CreateWorkrequest;
use Workdo\ZoomMeeting\Events\CreateZoommeeting;
use Workdo\Lead\Events\DealMoved;
use Workdo\Rotas\Events\DestroyRota;
use Workdo\FixEquipment\Events\CreateLocation as EquipmentLocation;
use Workdo\FormBuilder\Events\FormBuilderConvertTo;
use Workdo\LaundryManagement\Events\LaundryRequestCreate;
use Workdo\Lead\Events\LeadConvertDeal;
use Workdo\Lead\Events\LeadMoved;
use Workdo\Hrm\Events\LeaveStatus;
use Workdo\LaundryManagement\Events\LundaryRequestInvoiceCreate;
use Workdo\SupportTicket\Events\ReplyPublicTicket;
use Workdo\SupportTicket\Events\ReplyTicket;
use Workdo\Rotas\Events\RotaleaveStatus;
use Workdo\SalesAgent\Events\SalesAgentCreate;
use Workdo\SalesAgent\Events\SalesAgentOrderCreate;
use Workdo\SalesAgent\Events\SalesAgentOrderStatusUpdated;
use Workdo\SalesAgent\Events\SalesAgentProgramCreate;
use Workdo\SalesAgent\Events\SalesAgentRequestAccept;
use Workdo\SalesAgent\Events\SalesAgentRequestReject;
use Workdo\SalesAgent\Events\SalesAgentRequestSent;
use Workdo\VCard\Events\BusinessStatus;
use Workdo\Documents\Events\StatusChangeDocument;
use Workdo\Holidayz\Events\StatusChangeRoomBooking;
use Workdo\Portfolio\Events\UpdatePortfolioStatus;
use Workdo\Rotas\Events\UpdateRota;
use Workdo\Taskly\Events\UpdateTaskStage;
use App\Events\CreateUser;
use Workdo\WasteManagement\Events\WasteCollectionRequestCreate;
use Workdo\WasteManagement\Events\WasteInspectionStatusUpdate;
use Workdo\WasteManagement\Events\WastecollectionConvertedToTrip;
use Workdo\Whatsapp\Listeners\AddDayoffLis;
use Workdo\Whatsapp\Listeners\AppointmentStatusLis;
use Workdo\Whatsapp\Listeners\AssignActivityCultivationLis;
use Workdo\Whatsapp\Listeners\BankTransferPaymentStatusLis;
use Workdo\Whatsapp\Listeners\ChangeHotelThemeLis;
use Workdo\Whatsapp\Listeners\CompleteToDoLis;
use Workdo\Whatsapp\Listeners\ConvertToEmployeeLis;
use Workdo\Whatsapp\Listeners\CreateAccessoriesLis;
use Workdo\Whatsapp\Listeners\CreateAdmissionLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureActivitiesLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureCropLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureCultivationLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureCyclesLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureOfficesLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureProcessLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureSeasonLis;
use Workdo\Whatsapp\Listeners\CreateAgricultureServicesLis;
use Workdo\Whatsapp\Listeners\CreateAgriculturefleetLis;
use Workdo\Whatsapp\Listeners\CreateAnnouncementLis;
use Workdo\Whatsapp\Listeners\CreateAppointmentLis;
use Workdo\Whatsapp\Listeners\CreateAppointmentsLis;
use Workdo\Whatsapp\Listeners\CreateAppraisalLis;
use Workdo\Whatsapp\Listeners\CreateArticleLis;
use Workdo\Whatsapp\Listeners\CreateAssetDefectiveLis;
use Workdo\Whatsapp\Listeners\CreateAssetDistributionLis;
use Workdo\Whatsapp\Listeners\CreateAssetExtraLis;
use Workdo\Whatsapp\Listeners\CreateAssetLis;
use Workdo\Whatsapp\Listeners\CreateAssetsLis;
use Workdo\Whatsapp\Listeners\CreateAuditLis;
use Workdo\Whatsapp\Listeners\CreateAvailabilityLis;
use Workdo\Whatsapp\Listeners\CreateAwardLis;
use Workdo\Whatsapp\Listeners\CreateBillLis;
use Workdo\Whatsapp\Listeners\CreateBlogLis;
use Workdo\Whatsapp\Listeners\CreateBookLis;
use Workdo\Whatsapp\Listeners\CreateBookingCouponLis;
use Workdo\Whatsapp\Listeners\CreateBookingLis;
use Workdo\Whatsapp\Listeners\CreateBugLis;
use Workdo\Whatsapp\Listeners\CreateBusinessLis;
use Workdo\Whatsapp\Listeners\CreateCategoryLis;
use Workdo\Whatsapp\Listeners\CreateChallengeLis;
use Workdo\Whatsapp\Listeners\CreateChildLis;
use Workdo\Whatsapp\Listeners\CreateCleaningBookingLis;
use Workdo\Whatsapp\Listeners\CreateCleaningInvoiceLis;
use Workdo\Whatsapp\Listeners\CreateCleaningTeamLis;
use Workdo\Whatsapp\Listeners\CreateCmmsposLis;
use Workdo\Whatsapp\Listeners\CreateCommissionPlanLis;
use Workdo\Whatsapp\Listeners\CreateCommissionReceiptLis;
use Workdo\Whatsapp\Listeners\CreateCompanyPolicyLis;
use Workdo\Whatsapp\Listeners\CreateComponentLis;
use Workdo\Whatsapp\Listeners\CreateConsignmentLis;
use Workdo\Whatsapp\Listeners\CreateConsumablesLis;
use Workdo\Whatsapp\Listeners\CreateContactLis;
use Workdo\Whatsapp\Listeners\CreateContractLis;
use Workdo\Whatsapp\Listeners\CreateCourseLis;
use Workdo\Whatsapp\Listeners\CreateCourseOrderLis;
use Workdo\Whatsapp\Listeners\CreateCreativityLis;
use Workdo\Whatsapp\Listeners\CreateCustomPageLis;
use Workdo\Whatsapp\Listeners\CreateCustomerLis;
use Workdo\Whatsapp\Listeners\CreateDealLis;
use Workdo\Whatsapp\Listeners\CreateDoctorLis;
use Workdo\Whatsapp\Listeners\CreateDocumentsLis;
use Workdo\Whatsapp\Listeners\CreateEventLis;
use Workdo\Whatsapp\Listeners\CreateFinacialGoalLis;
use Workdo\Whatsapp\Listeners\CreateFixEquipComponentLis;
use Workdo\Whatsapp\Listeners\CreateFleetPaymentLis;
use Workdo\Whatsapp\Listeners\CreateFormFieldLis;
use Workdo\Whatsapp\Listeners\CreateFormLis;
use Workdo\Whatsapp\Listeners\CreateFuelLis;
use Workdo\Whatsapp\Listeners\CreateGoalTrackingLis;
use Workdo\Whatsapp\Listeners\CreateHolidayLis;
use Workdo\Whatsapp\Listeners\CreateHospitalAppointmentLis;
use Workdo\Whatsapp\Listeners\CreateHospitalMedicineLis;
use Workdo\Whatsapp\Listeners\CreateHotelCustomerLis;
use Workdo\Whatsapp\Listeners\CreateHotelLis;
use Workdo\Whatsapp\Listeners\CreateHotelServiceLis;
use Workdo\Whatsapp\Listeners\CreateIndicatorLis;
use Workdo\Whatsapp\Listeners\CreateInquiryLis;
use Workdo\Whatsapp\Listeners\CreateInspectionListLis;
use Workdo\Whatsapp\Listeners\CreateInspectionRequestLis;
use Workdo\Whatsapp\Listeners\CreateInspectionVehicleLis;
use Workdo\Whatsapp\Listeners\CreateInsuranceLis;
use Workdo\Whatsapp\Listeners\CreateInterviewScheduleLis;
use Workdo\Whatsapp\Listeners\CreateInvoiceLis;
use Workdo\Whatsapp\Listeners\CreateJobApplicationLis;
use Workdo\Whatsapp\Listeners\CreateJobLis;
use Workdo\Whatsapp\Listeners\CreateJournalAccountLis;
use Workdo\Whatsapp\Listeners\CreateLeadLis;
use Workdo\Whatsapp\Listeners\CreateLicenceLis;
use Workdo\Whatsapp\Listeners\CreateLocationLis;
use Workdo\Whatsapp\Listeners\CreateMachineLis;
use Workdo\Whatsapp\Listeners\CreateMaintenanceLis;
use Workdo\Whatsapp\Listeners\CreateMaintenancesLis;
use Workdo\Whatsapp\Listeners\CreateMeetingLis;
use Workdo\Whatsapp\Listeners\CreateMilestoneLis;
use Workdo\Whatsapp\Listeners\CreateMonthlyPayslipLis;
use Workdo\Whatsapp\Listeners\CreateNewspaperAdsLis;
use Workdo\Whatsapp\Listeners\CreateNewspaperAgentLis;
use Workdo\Whatsapp\Listeners\CreateNewspaperDistributionsLis;
use Workdo\Whatsapp\Listeners\CreateNewspaperJournalistInfoLis;
use Workdo\Whatsapp\Listeners\CreateNewspaperJournalistLis;
use Workdo\Whatsapp\Listeners\CreateNewspaperLis;
use Workdo\Whatsapp\Listeners\CreateNotesLis;
use Workdo\Whatsapp\Listeners\CreateParentLis;
use Workdo\Whatsapp\Listeners\CreatePartLis;
use Workdo\Whatsapp\Listeners\CreatePatientLis;
use Workdo\Whatsapp\Listeners\CreatePaymentLis;
use Workdo\Whatsapp\Listeners\CreatePersonDetailLis;
use Workdo\Whatsapp\Listeners\CreatePmsLis;
use Workdo\Whatsapp\Listeners\CreatePortfolioLis;
use Workdo\Whatsapp\Listeners\CreateProductLis;
use Workdo\Whatsapp\Listeners\CreateProjectLis;
use Workdo\Whatsapp\Listeners\CreatePropertyInvoiceLis;
use Workdo\Whatsapp\Listeners\CreatePropertyLis;
use Workdo\Whatsapp\Listeners\CreatePropertyUnitLis;
use Workdo\Whatsapp\Listeners\CreateProposalLis;
use Workdo\Whatsapp\Listeners\CreatePublicTicketLis;
use Workdo\Whatsapp\Listeners\CreatePurchaseLis;
use Workdo\Whatsapp\Listeners\CreatePurchaseOrderLis;
use Workdo\Whatsapp\Listeners\CreateQuoteLis;
use Workdo\Whatsapp\Listeners\CreateRatingLis;
use Workdo\Whatsapp\Listeners\CreateRattingLis;
use Workdo\Whatsapp\Listeners\CreateRepairRequestLis;
use Workdo\Whatsapp\Listeners\CreateRetainerLis;
use Workdo\Whatsapp\Listeners\CreateRevenueLis;
use Workdo\Whatsapp\Listeners\CreateRoomBookingLis;
use Workdo\Whatsapp\Listeners\CreateRoomFacilityLis;
use Workdo\Whatsapp\Listeners\CreateRoomLis;
use Workdo\Whatsapp\Listeners\CreateRotaLis;
use Workdo\Whatsapp\Listeners\CreateSaleOrderLis;
use Workdo\Whatsapp\Listeners\CreateSalesInvoiceLis;
use Workdo\Whatsapp\Listeners\CreateSalesOrderLis;
use Workdo\Whatsapp\Listeners\CreateSchoolEmployeeLis;
use Workdo\Whatsapp\Listeners\CreateSchoolHomeworkLis;
use Workdo\Whatsapp\Listeners\CreateSchoolParentLis;
use Workdo\Whatsapp\Listeners\CreateSchoolStudentLis;
use Workdo\Whatsapp\Listeners\CreateSeasonLis;
use Workdo\Whatsapp\Listeners\CreateSpreadsheetLis;
use Workdo\Whatsapp\Listeners\CreateSubjectLis;
use Workdo\Whatsapp\Listeners\CreateSupplierLis;
use Workdo\Whatsapp\Listeners\CreateTaskCommentLis;
use Workdo\Whatsapp\Listeners\CreateTaskLis;
use Workdo\Whatsapp\Listeners\CreateTemplateLis;
use Workdo\Whatsapp\Listeners\CreateTenantLis;
use Workdo\Whatsapp\Listeners\CreateTicketLis;
use Workdo\Whatsapp\Listeners\CreateTimeTrackerLis;
use Workdo\Whatsapp\Listeners\CreateTimesheetLis;
use Workdo\Whatsapp\Listeners\CreateTimetableLis;
use Workdo\Whatsapp\Listeners\CreateToDoLis;
use Workdo\Whatsapp\Listeners\CreateTourBookingLis;
use Workdo\Whatsapp\Listeners\CreateTourBookingPaymentLis;
use Workdo\Whatsapp\Listeners\CreateTourDetailLis;
use Workdo\Whatsapp\Listeners\CreateTourInquiryLis;
use Workdo\Whatsapp\Listeners\CreateTourLis;
use Workdo\Whatsapp\Listeners\CreateTrainerLis;
use Workdo\Whatsapp\Listeners\CreateTransportTypeLis;
use Workdo\Whatsapp\Listeners\CreateTripLis;
use Workdo\Whatsapp\Listeners\CreateVehicleLis;
use Workdo\Whatsapp\Listeners\CreateVendorLis;
use Workdo\Whatsapp\Listeners\CreateVisitReasonLis;
use Workdo\Whatsapp\Listeners\CreateVisitorLis;
use Workdo\Whatsapp\Listeners\CreateWarehouseLis;
use Workdo\Whatsapp\Listeners\CreateWoocommerceProductLis;
use Workdo\Whatsapp\Listeners\CreateWorkflowLis;
use Workdo\Whatsapp\Listeners\CreateWorkorderLis;
use Workdo\Whatsapp\Listeners\CreateWorkrequestLis;
use Workdo\Whatsapp\Listeners\CreateZoommeetingLis;
use Workdo\Whatsapp\Listeners\DealMovedLis;
use Workdo\Whatsapp\Listeners\DestroyRotaLis;
use Workdo\Whatsapp\Listeners\EquipmentLocationLis;
use Workdo\Whatsapp\Listeners\FormBuilderConvertToLis;
use Workdo\Whatsapp\Listeners\LaundryRequestCreateLis;
use Workdo\Whatsapp\Listeners\LeadConvertDealLis;
use Workdo\Whatsapp\Listeners\LeadMovedLis;
use Workdo\Whatsapp\Listeners\LeaveStatusLis;
use Workdo\Whatsapp\Listeners\LundaryRequestInvoiceCreateLis;
use Workdo\Whatsapp\Listeners\ReplyPublicTicketLis;
use Workdo\Whatsapp\Listeners\ReplyTicketLis;
use Workdo\Whatsapp\Listeners\RotaleaveStatusLis;
use Workdo\Whatsapp\Listeners\SalesAgentCreateLis;
use Workdo\Whatsapp\Listeners\SalesAgentOrderCreateLis;
use Workdo\Whatsapp\Listeners\SalesAgentOrderStatusUpdatedLis;
use Workdo\Whatsapp\Listeners\SalesAgentProgramCreateLis;
use Workdo\Whatsapp\Listeners\SalesAgentRequestAcceptLis;
use Workdo\Whatsapp\Listeners\SalesAgentRequestRejectLis;
use Workdo\Whatsapp\Listeners\SalesAgentRequestSentLis;
use Workdo\Whatsapp\Listeners\StatusChangeBusinessLis;
use Workdo\Whatsapp\Listeners\StatusChangeDocumentLis;
use Workdo\Whatsapp\Listeners\StatusChangeRoomBookingLis;
use Workdo\Whatsapp\Listeners\UpdatePortfolioStatusLis;
use Workdo\Whatsapp\Listeners\UpdateRotaLis;
use Workdo\Whatsapp\Listeners\UpdateTaskStageLis;
use Workdo\Whatsapp\Listeners\UserCreate;
use Workdo\Whatsapp\Listeners\WasteCollectionRequestCreateLis;
use Workdo\Whatsapp\Listeners\WasteInspectionStatusUpdateLis;
use Workdo\Whatsapp\Listeners\WastecollectionConvertedToTripLis;

class EventServiceProvider extends Provider
{
    /**
     * Determine if events and listeners should be automatically discovered.
     *
     * @return bool
     */
    protected $listen = [
        CompanySettingEvent::class => [
            CompanySettingListener::class,
        ],
        CompanySettingMenuEvent::class => [
            CompanySettingMenuListener::class,
        ],
        CreatePaymentInvoice::class => [
            CreatePaymentInvoiceLis::class
        ],
        SentInvoice::class => [
            CreatePaymentInvoiceLis::class
        ],
        PaymentDestroyInvoice::class => [
            CreatePaymentInvoiceLis::class
        ],
        StatusChangeProposal::class => [
            StatusChangeProposalLis::class
        ],
        SentProposal::class => [
            StatusChangeProposalLis::class
        ],
        CreatePaymentRetainer::class => [
            CreatePaymentRetainerLis::class
        ],
        PaymentDestroyRetainer::class => [
            CreatePaymentRetainerLis::class
        ],
        PaypalPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaytabPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CoingatePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaytmPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        MercadoPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        FlutterwavePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PayfastPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        StripePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        MolliePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaystackPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        RazorpayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        SkrillPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        IyzipayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        ToyyibpayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        SSpayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        YooKassaPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaytrPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        AamarPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CashfreePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        BenefitPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaddlePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        MidtransPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        XenditPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        TapPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        KhaltiPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PhonePePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        AuthorizeNetStatus::class => [
            CompanyPaymentLis::class
        ],
        PayHerePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        PaiementProPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        FedapayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CinetPayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        NepalstePaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        SenangPayPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        CybersourceStatus::class => [
            CompanyPaymentLis::class
        ],
        OzowPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        TwoCheckoutPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        EasebuzzPaymentStatus::class => [
            CompanyPaymentLis::class
        ],
        AddDayoff::class => [
        AddDayoffLis::class
        ],
        AppointmentStatus::class => [
        AppointmentStatusLis::class
        ],
        AssignActivityCultivation::class => [
        AssignActivityCultivationLis::class
        ],
        BankTransferPaymentStatus::class => [
        BankTransferPaymentStatusLis::class
        ],
        ChangeHotelTheme::class => [
        ChangeHotelThemeLis::class
        ],
        CompanySettingEvent::class => [
        CompanySettingListener::class
        ],
        CompanySettingMenuEvent::class => [
        CompanySettingMenuListener::class
        ],
        CompleteToDo::class => [
        CompleteToDoLis::class
        ],
        ConvertToEmployee::class => [
        ConvertToEmployeeLis::class
        ],
        CreateAccessories::class => [
        CreateAccessoriesLis::class
        ],
        CreateAdmission::class => [
        CreateAdmissionLis::class
        ],
        CreateAgricultureActivities::class => [
        CreateAgricultureActivitiesLis::class
        ],
        CreateAgricultureCrop::class => [
        CreateAgricultureCropLis::class
        ],
        CreateAgricultureCultivation::class => [
        CreateAgricultureCultivationLis::class
        ],
        CreateAgricultureCycles::class => [
        CreateAgricultureCyclesLis::class
        ],
        CreateAgricultureOffices::class => [
        CreateAgricultureOfficesLis::class
        ],
        CreateAgricultureProcess::class => [
        CreateAgricultureProcessLis::class
        ],
        CreateAgricultureSeason::class => [
        CreateAgricultureSeasonLis::class
        ],
        CreateAgricultureServices::class => [
        CreateAgricultureServicesLis::class
        ],
        CreateAgriculturefleet::class => [
        CreateAgriculturefleetLis::class
        ],
        CreateAnnouncement::class => [
        CreateAnnouncementLis::class
        ],
        CreateAppointment::class => [
        CreateAppointmentLis::class
        ],
        CreateAppointments::class => [
        CreateAppointmentsLis::class
        ],
        CreateAppraisal::class => [
        CreateAppraisalLis::class
        ],
        CreateArticle::class => [
        CreateArticleLis::class
        ],
        CreateAssetDefective::class => [
        CreateAssetDefectiveLis::class
        ],
        CreateAssetDistribution::class => [
        CreateAssetDistributionLis::class
        ],
        CreateAssetExtra::class => [
        CreateAssetExtraLis::class
        ],
        CreateAsset::class => [
        CreateAssetLis::class
        ],
        CreateAssets::class => [
        CreateAssetsLis::class
        ],
        CreateAudit::class => [
        CreateAuditLis::class
        ],
        CreateAvailability::class => [
        CreateAvailabilityLis::class
        ],
        CreateAward::class => [
        CreateAwardLis::class
        ],
        CreateBill::class => [
        CreateBillLis::class
        ],
        CreateBlog::class => [
        CreateBlogLis::class
        ],
        CreateBook::class => [
        CreateBookLis::class
        ],
        CreateBookingCoupon::class => [
        CreateBookingCouponLis::class
        ],
        CreateBooking::class => [
        CreateBookingLis::class
        ],
        CreateBug::class => [
        CreateBugLis::class
        ],
        CreateBusiness::class => [
        CreateBusinessLis::class
        ],
        CreateCategory::class => [
        CreateCategoryLis::class
        ],
        CreateChallenge::class => [
        CreateChallengeLis::class
        ],
        CreateChild::class => [
        CreateChildLis::class
        ],
        CreateCleaningBooking::class => [
        CreateCleaningBookingLis::class
        ],
        CreateCleaningInvoice::class => [
        CreateCleaningInvoiceLis::class
        ],
        CreateCleaningTeam::class => [
        CreateCleaningTeamLis::class
        ],
        CreateCmmspos::class => [
        CreateCmmsposLis::class
        ],
        CreateCommissionPlan::class => [
        CreateCommissionPlanLis::class
        ],
        CreateCommissionReceipt::class => [
        CreateCommissionReceiptLis::class
        ],
        CreateCompanyPolicy::class => [
        CreateCompanyPolicyLis::class
        ],
        CreateComponent::class => [
        CreateComponentLis::class
        ],
        CreateConsignment::class => [
        CreateConsignmentLis::class
        ],
        CreateConsumables::class => [
        CreateConsumablesLis::class
        ],
        CreateContact::class => [
        CreateContactLis::class
        ],
        CreateContract::class => [
        CreateContractLis::class
        ],
        CreateCourse::class => [
        CreateCourseLis::class
        ],
        CreateCourseOrder::class => [
        CreateCourseOrderLis::class
        ],
        CreateCreativity::class => [
        CreateCreativityLis::class
        ],
        CreateCustomPage::class => [
        CreateCustomPageLis::class
        ],
        CreateCustomer::class => [
        CreateCustomerLis::class
        ],
        CreateDeal::class => [
        CreateDealLis::class
        ],
        CreateDoctor::class => [
        CreateDoctorLis::class
        ],
        CreateDocuments::class => [
        CreateDocumentsLis::class
        ],
        CreateEvent::class => [
        CreateEventLis::class
        ],
        CreateFinacialGoal::class => [
        CreateFinacialGoalLis::class
        ],
        CreateFixEquipComponent::class => [
        CreateFixEquipComponentLis::class
        ],
        CreateFleetPayment::class => [
        CreateFleetPaymentLis::class
        ],
        CreateFormField::class => [
        CreateFormFieldLis::class
        ],
        CreateForm::class => [
        CreateFormLis::class
        ],
        CreateFuel::class => [
        CreateFuelLis::class
        ],
        CreateGoalTracking::class => [
        CreateGoalTrackingLis::class
        ],
        CreateHolidays::class => [
        CreateHolidayLis::class
        ],
        CreateHospitalAppointment::class => [
        CreateHospitalAppointmentLis::class
        ],
        CreateHospitalMedicine::class => [
        CreateHospitalMedicineLis::class
        ],
        CreateHotelCustomer::class => [
        CreateHotelCustomerLis::class
        ],
        CreateHotel::class => [
        CreateHotelLis::class
        ],
        CreateHotelService::class => [
        CreateHotelServiceLis::class
        ],
        CreateIndicator::class => [
        CreateIndicatorLis::class
        ],
        CreateInquiry::class => [
        CreateInquiryLis::class
        ],
        CreateInspectionList::class => [
        CreateInspectionListLis::class
        ],
        CreateInspectionRequest::class => [
        CreateInspectionRequestLis::class
        ],
        CreateInspectionVehicle::class => [
        CreateInspectionVehicleLis::class
        ],
        CreateInsurance::class => [
        CreateInsuranceLis::class
        ],
        CreateInterviewSchedule::class => [
        CreateInterviewScheduleLis::class
        ],
        CreateInvoice::class => [
        CreateInvoiceLis::class
        ],
        CreateJobApplication::class => [
        CreateJobApplicationLis::class
        ],
        CreateJob::class => [
        CreateJobLis::class
        ],
        CreateJournalAccount::class => [
        CreateJournalAccountLis::class
        ],
        CreateLead::class => [
        CreateLeadLis::class
        ],
        CreateLicence::class => [
        CreateLicenceLis::class
        ],
        CreateLocation::class => [
        CreateLocationLis::class
        ],
        CreateMachine::class => [
        CreateMachineLis::class
        ],
        CreateMaintenance::class => [
        CreateMaintenanceLis::class
        ],
        CreateMaintenances::class => [
        CreateMaintenancesLis::class
        ],
        CreateMeeting::class => [
        CreateMeetingLis::class
        ],
        CreateMilestone::class => [
        CreateMilestoneLis::class
        ],
        CreateMonthlyPayslip::class => [
        CreateMonthlyPayslipLis::class
        ],
        CreateNewspaperAds::class => [
        CreateNewspaperAdsLis::class
        ],
        CreateNewspaperAgent::class => [
        CreateNewspaperAgentLis::class
        ],
        CreateNewspaperDistributions::class => [
        CreateNewspaperDistributionsLis::class
        ],
        CreateNewspaperJournalistInfo::class => [
        CreateNewspaperJournalistInfoLis::class
        ],
        CreateNewspaperJournalist::class => [
        CreateNewspaperJournalistLis::class
        ],
        CreateNewspaper::class => [
        CreateNewspaperLis::class
        ],
        CreateNotes::class => [
        CreateNotesLis::class
        ],
        CreateParent::class => [
        CreateParentLis::class
        ],
        CreatePart::class => [
        CreatePartLis::class
        ],
        CreatePatient::class => [
        CreatePatientLis::class
        ],
        CreatePayment::class => [
        CreatePaymentLis::class
        ],
        CreatePersonDetail::class => [
        CreatePersonDetailLis::class
        ],
        CreatePms::class => [
        CreatePmsLis::class
        ],
        CreatePortfolio::class => [
        CreatePortfolioLis::class
        ],
        CreateProduct::class => [
        CreateProductLis::class
        ],
        CreateProject::class => [
        CreateProjectLis::class
        ],
        CreatePropertyInvoice::class => [
        CreatePropertyInvoiceLis::class
        ],
        CreateProperty::class => [
        CreatePropertyLis::class
        ],
        CreatePropertyUnit::class => [
        CreatePropertyUnitLis::class
        ],
        CreateProposal::class => [
        CreateProposalLis::class
        ],
        CreatePublicTicket::class => [
        CreatePublicTicketLis::class
        ],
        CreatePurchase::class => [
        CreatePurchaseLis::class
        ],
        CreatePurchaseOrder::class => [
        CreatePurchaseOrderLis::class
        ],
        CreateQuote::class => [
        CreateQuoteLis::class
        ],
        CreateRating::class => [
        CreateRatingLis::class
        ],
        CreateRatting::class => [
        CreateRattingLis::class
        ],
        CreateRepairRequest::class => [
        CreateRepairRequestLis::class
        ],
        CreateRetainer::class => [
        CreateRetainerLis::class
        ],
        CreateRevenue::class => [
        CreateRevenueLis::class
        ],
        CreateRoomBooking::class => [
        CreateRoomBookingLis::class
        ],
        CreateRoomFacility::class => [
        CreateRoomFacilityLis::class
        ],
        CreateRoom::class => [
        CreateRoomLis::class
        ],
        CreateRota::class => [
        CreateRotaLis::class
        ],
        CreateSaleOrder::class => [
        CreateSaleOrderLis::class
        ],
        CreateSalesInvoice::class => [
        CreateSalesInvoiceLis::class
        ],
        CreateSalesOrder::class => [
        CreateSalesOrderLis::class
        ],
        CreateSchoolEmployee::class => [
        CreateSchoolEmployeeLis::class
        ],
        CreateSchoolHomework::class => [
        CreateSchoolHomeworkLis::class
        ],
        CreateSchoolParent::class => [
        CreateSchoolParentLis::class
        ],
        CreateSchoolStudent::class => [
        CreateSchoolStudentLis::class
        ],
        CreateSeason::class => [
        CreateSeasonLis::class
        ],
        CreateSpreadsheet::class => [
        CreateSpreadsheetLis::class
        ],
        CreateSubject::class => [
        CreateSubjectLis::class
        ],
        CreateSupplier::class => [
        CreateSupplierLis::class
        ],
        CreateTaskComment::class => [
        CreateTaskCommentLis::class
        ],
        CreateTask::class => [
        CreateTaskLis::class
        ],
        CreateTemplate::class => [
        CreateTemplateLis::class
        ],
        CreateTenant::class => [
        CreateTenantLis::class
        ],
        CreateTicket::class => [
        CreateTicketLis::class
        ],
        CreateTimeTracker::class => [
        CreateTimeTrackerLis::class
        ],
        CreateTimesheet::class => [
        CreateTimesheetLis::class
        ],
        CreateTimetable::class => [
        CreateTimetableLis::class
        ],
        CreateToDo::class => [
        CreateToDoLis::class
        ],
        CreateTourBooking::class => [
        CreateTourBookingLis::class
        ],
        CreateTourBookingPayment::class => [
        CreateTourBookingPaymentLis::class
        ],
        CreateTourDetail::class => [
        CreateTourDetailLis::class
        ],
        CreateTourInquiry::class => [
        CreateTourInquiryLis::class
        ],
        CreateTour::class => [
        CreateTourLis::class
        ],
        CreateTrainer::class => [
        CreateTrainerLis::class
        ],
        CreateTransportType::class => [
        CreateTransportTypeLis::class
        ],
        CreateTrip::class => [
        CreateTripLis::class
        ],
        CreateVehicle::class => [
        CreateVehicleLis::class
        ],
        CreateVendor::class => [
        CreateVendorLis::class
        ],
        CreateVisitReason::class => [
        CreateVisitReasonLis::class
        ],
        CreateVisitor::class => [
        CreateVisitorLis::class
        ],
        CreateWarehouse::class => [
        CreateWarehouseLis::class
        ],
        CreateWoocommerceProduct::class => [
        CreateWoocommerceProductLis::class
        ],
        CreateWorkflow::class => [
        CreateWorkflowLis::class
        ],
        CreateWorkorder::class => [
        CreateWorkorderLis::class
        ],
        CreateWorkrequest::class => [
        CreateWorkrequestLis::class
        ],
        CreateZoommeeting::class => [
        CreateZoommeetingLis::class
        ],
        DealMoved::class => [
        DealMovedLis::class
        ],
        DestroyRota::class => [
        DestroyRotaLis::class
        ],
        EquipmentLocation::class => [
        EquipmentLocationLis::class
        ],
        FormBuilderConvertTo::class => [
        FormBuilderConvertToLis::class
        ],
        LaundryRequestCreate::class => [
        LaundryRequestCreateLis::class
        ],
        LeadConvertDeal::class => [
        LeadConvertDealLis::class
        ],
        LeadMoved::class => [
        LeadMovedLis::class
        ],
        LeaveStatus::class => [
        LeaveStatusLis::class
        ],
        LundaryRequestInvoiceCreate::class => [
        LundaryRequestInvoiceCreateLis::class
        ],
        ReplyPublicTicket::class => [
        ReplyPublicTicketLis::class
        ],
        ReplyTicket::class => [
        ReplyTicketLis::class
        ],
        RotaleaveStatus::class => [
        RotaleaveStatusLis::class
        ],
        SalesAgentCreate::class => [
        SalesAgentCreateLis::class
        ],
        SalesAgentOrderCreate::class => [
        SalesAgentOrderCreateLis::class
        ],
        SalesAgentOrderStatusUpdated::class => [
        SalesAgentOrderStatusUpdatedLis::class
        ],
        SalesAgentProgramCreate::class => [
        SalesAgentProgramCreateLis::class
        ],
        SalesAgentRequestAccept::class => [
        SalesAgentRequestAcceptLis::class
        ],
        SalesAgentRequestReject::class => [
        SalesAgentRequestRejectLis::class
        ],
        SalesAgentRequestSent::class => [
        SalesAgentRequestSentLis::class
        ],
        BusinessStatus::class => [
        StatusChangeBusinessLis::class
        ],
        StatusChangeDocument::class => [
        StatusChangeDocumentLis::class
        ],
        StatusChangeRoomBooking::class => [
        StatusChangeRoomBookingLis::class
        ],
        UpdatePortfolioStatus::class => [
        UpdatePortfolioStatusLis::class
        ],
        UpdateRota::class => [
        UpdateRotaLis::class
        ],
        UpdateTaskStage::class => [
        UpdateTaskStageLis::class
        ],
        CreateUser::class => [
        UserCreate::class
        ],
        WasteCollectionRequestCreate::class => [
        WasteCollectionRequestCreateLis::class
        ],
        WasteInspectionStatusUpdate::class => [
        WasteInspectionStatusUpdateLis::class
        ],
        WastecollectionConvertedToTrip::class => [
        WastecollectionConvertedToTripLis::class
        ],
            
    ];

    /**
     * Get the listener directories that should be used to discover events.
     *
     * @return array
     */
    protected function discoverEventsWithin()
    {
        return [
            __DIR__ . '/../Listeners',
        ];
    }
}
