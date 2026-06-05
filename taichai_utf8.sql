--
-- PostgreSQL database dump
--

\restrict 8ungj90eOzNpQMmZcuqT119V8SwfyxXegDVMNxbHoKLSpUOh0A32LWMeUt5kWct

-- Dumped from database version 13.23
-- Dumped by pg_dump version 13.23

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: admin_activity_logs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.admin_activity_logs (
    id bigint NOT NULL,
    user_id integer NOT NULL,
    action character varying(255) NOT NULL,
    ip_address inet,
    user_agent character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.admin_activity_logs OWNER TO postgres;

--
-- Name: admin_activity_logs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.admin_activity_logs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.admin_activity_logs_id_seq OWNER TO postgres;

--
-- Name: admin_activity_logs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.admin_activity_logs_id_seq OWNED BY public.admin_activity_logs.id;


--
-- Name: banners; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.banners (
    id bigint NOT NULL,
    title character varying(255),
    subtitle character varying(255),
    tagline character varying(255),
    image character varying(255),
    link_type character varying(255) DEFAULT 'external'::character varying NOT NULL,
    voucher_id bigint,
    vendor_detail_id bigint,
    external_url character varying(255),
    status boolean DEFAULT true NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    CONSTRAINT banners_link_type_check CHECK (((link_type)::text = ANY ((ARRAY['voucher'::character varying, 'vendor'::character varying, 'external'::character varying])::text[])))
);


ALTER TABLE public.banners OWNER TO postgres;

--
-- Name: banners_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.banners_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.banners_id_seq OWNER TO postgres;

--
-- Name: banners_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.banners_id_seq OWNED BY public.banners.id;


--
-- Name: best_shapes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.best_shapes (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.best_shapes OWNER TO postgres;

--
-- Name: best_shapes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.best_shapes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.best_shapes_id_seq OWNER TO postgres;

--
-- Name: best_shapes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.best_shapes_id_seq OWNED BY public.best_shapes.id;


--
-- Name: body_types; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.body_types (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    image character varying(255),
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.body_types OWNER TO postgres;

--
-- Name: body_types_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.body_types_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.body_types_id_seq OWNER TO postgres;

--
-- Name: body_types_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.body_types_id_seq OWNED BY public.body_types.id;


--
-- Name: bothering_issues; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.bothering_issues (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.bothering_issues OWNER TO postgres;

--
-- Name: bothering_issues_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.bothering_issues_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.bothering_issues_id_seq OWNER TO postgres;

--
-- Name: bothering_issues_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.bothering_issues_id_seq OWNED BY public.bothering_issues.id;


--
-- Name: business_types; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.business_types (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.business_types OWNER TO postgres;

--
-- Name: business_types_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.business_types_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.business_types_id_seq OWNER TO postgres;

--
-- Name: business_types_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.business_types_id_seq OWNED BY public.business_types.id;


--
-- Name: cache; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache (
    key character varying(255) NOT NULL,
    value text NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache OWNER TO postgres;

--
-- Name: cache_locks; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cache_locks (
    key character varying(255) NOT NULL,
    owner character varying(255) NOT NULL,
    expiration integer NOT NULL
);


ALTER TABLE public.cache_locks OWNER TO postgres;

--
-- Name: categories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.categories (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    description text,
    status smallint DEFAULT '1'::smallint NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    image character varying(255),
    icon character varying(255)
);


ALTER TABLE public.categories OWNER TO postgres;

--
-- Name: categories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.categories_id_seq OWNER TO postgres;

--
-- Name: categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.categories_id_seq OWNED BY public.categories.id;


--
-- Name: cms_pages; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.cms_pages (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    description text,
    status smallint DEFAULT '1'::smallint NOT NULL,
    created_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.cms_pages OWNER TO postgres;

--
-- Name: cms_pages_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.cms_pages_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.cms_pages_id_seq OWNER TO postgres;

--
-- Name: cms_pages_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.cms_pages_id_seq OWNED BY public.cms_pages.id;


--
-- Name: contact_us; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.contact_us (
    id bigint NOT NULL,
    name character varying(255),
    email character varying(255),
    subject character varying(255) NOT NULL,
    message text NOT NULL,
    phone character varying(255),
    business_type character varying(255),
    vat_number character varying(255),
    business_address character varying(255),
    is_read boolean DEFAULT false NOT NULL,
    admin_notes text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.contact_us OWNER TO postgres;

--
-- Name: contact_us_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.contact_us_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.contact_us_id_seq OWNER TO postgres;

--
-- Name: contact_us_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.contact_us_id_seq OWNED BY public.contact_us.id;


--
-- Name: countries; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.countries (
    id bigint NOT NULL,
    name character varying(1500) NOT NULL,
    prefix character varying(20) NOT NULL,
    dial_code character varying(100) NOT NULL,
    active character varying(255) DEFAULT '1'::character varying NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.countries OWNER TO postgres;

--
-- Name: countries_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.countries_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.countries_id_seq OWNER TO postgres;

--
-- Name: countries_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.countries_id_seq OWNED BY public.countries.id;


--
-- Name: energy_levels; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.energy_levels (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.energy_levels OWNER TO postgres;

--
-- Name: energy_levels_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.energy_levels_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.energy_levels_id_seq OWNER TO postgres;

--
-- Name: energy_levels_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.energy_levels_id_seq OWNED BY public.energy_levels.id;


--
-- Name: failed_jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.failed_jobs (
    id bigint NOT NULL,
    uuid character varying(255) NOT NULL,
    connection text NOT NULL,
    queue text NOT NULL,
    payload text NOT NULL,
    exception text NOT NULL,
    failed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL
);


ALTER TABLE public.failed_jobs OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.failed_jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.failed_jobs_id_seq OWNER TO postgres;

--
-- Name: failed_jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.failed_jobs_id_seq OWNED BY public.failed_jobs.id;


--
-- Name: faqs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.faqs (
    id bigint NOT NULL,
    question character varying(255) NOT NULL,
    answer text NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    status boolean DEFAULT true NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    type character varying(255) DEFAULT 'customer'::character varying
);


ALTER TABLE public.faqs OWNER TO postgres;

--
-- Name: faqs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.faqs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.faqs_id_seq OWNER TO postgres;

--
-- Name: faqs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.faqs_id_seq OWNED BY public.faqs.id;


--
-- Name: food_hygiene_ratings; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.food_hygiene_ratings (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    rating_value integer,
    description text,
    status smallint DEFAULT '1'::smallint NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.food_hygiene_ratings OWNER TO postgres;

--
-- Name: food_hygiene_ratings_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.food_hygiene_ratings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.food_hygiene_ratings_id_seq OWNER TO postgres;

--
-- Name: food_hygiene_ratings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.food_hygiene_ratings_id_seq OWNED BY public.food_hygiene_ratings.id;


--
-- Name: home_section_vouchers; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.home_section_vouchers (
    id bigint NOT NULL,
    home_section_id bigint NOT NULL,
    voucher_id bigint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.home_section_vouchers OWNER TO postgres;

--
-- Name: home_section_vouchers_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.home_section_vouchers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.home_section_vouchers_id_seq OWNER TO postgres;

--
-- Name: home_section_vouchers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.home_section_vouchers_id_seq OWNED BY public.home_section_vouchers.id;


--
-- Name: home_sections; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.home_sections (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    type character varying(255) DEFAULT 'trending'::character varying NOT NULL,
    category_id bigint,
    sort_order integer DEFAULT 0 NOT NULL,
    status boolean DEFAULT true NOT NULL,
    created_by bigint,
    updated_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    icon character varying(255),
    CONSTRAINT home_sections_type_check CHECK (((type)::text = ANY ((ARRAY['trending'::character varying, 'featured'::character varying, 'category'::character varying])::text[])))
);


ALTER TABLE public.home_sections OWNER TO postgres;

--
-- Name: home_sections_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.home_sections_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.home_sections_id_seq OWNER TO postgres;

--
-- Name: home_sections_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.home_sections_id_seq OWNED BY public.home_sections.id;


--
-- Name: job_batches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.job_batches (
    id character varying(255) NOT NULL,
    name character varying(255) NOT NULL,
    total_jobs integer NOT NULL,
    pending_jobs integer NOT NULL,
    failed_jobs integer NOT NULL,
    failed_job_ids text NOT NULL,
    options text,
    cancelled_at integer,
    created_at integer NOT NULL,
    finished_at integer
);


ALTER TABLE public.job_batches OWNER TO postgres;

--
-- Name: jobs; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.jobs (
    id bigint NOT NULL,
    queue character varying(255) NOT NULL,
    payload text NOT NULL,
    attempts smallint NOT NULL,
    reserved_at integer,
    available_at integer NOT NULL,
    created_at integer NOT NULL
);


ALTER TABLE public.jobs OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.jobs_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.jobs_id_seq OWNER TO postgres;

--
-- Name: jobs_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.jobs_id_seq OWNED BY public.jobs.id;


--
-- Name: main_goals; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.main_goals (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.main_goals OWNER TO postgres;

--
-- Name: main_goals_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.main_goals_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.main_goals_id_seq OWNER TO postgres;

--
-- Name: main_goals_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.main_goals_id_seq OWNED BY public.main_goals.id;


--
-- Name: membership_plan_categories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.membership_plan_categories (
    id bigint NOT NULL,
    membership_plan_id bigint NOT NULL,
    category_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.membership_plan_categories OWNER TO postgres;

--
-- Name: membership_plan_categories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.membership_plan_categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.membership_plan_categories_id_seq OWNER TO postgres;

--
-- Name: membership_plan_categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.membership_plan_categories_id_seq OWNED BY public.membership_plan_categories.id;


--
-- Name: membership_plans; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.membership_plans (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    subtitle character varying(255),
    description text,
    price numeric(10,2) NOT NULL,
    no_of_days integer NOT NULL,
    icon_image character varying(255),
    status smallint DEFAULT '1'::smallint NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    trial_days integer DEFAULT 0
);


ALTER TABLE public.membership_plans OWNER TO postgres;

--
-- Name: membership_plans_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.membership_plans_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.membership_plans_id_seq OWNER TO postgres;

--
-- Name: membership_plans_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.membership_plans_id_seq OWNED BY public.membership_plans.id;


--
-- Name: membership_purchases; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.membership_purchases (
    id bigint NOT NULL,
    membership_plan_id bigint NOT NULL,
    purchase_code character varying(255) NOT NULL,
    price numeric(15,2) NOT NULL,
    total numeric(15,2) NOT NULL,
    user_id bigint NOT NULL,
    company_id bigint,
    note text,
    payment_type integer NOT NULL,
    payment_response text,
    is_paid integer DEFAULT 0 NOT NULL,
    status integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.membership_purchases OWNER TO postgres;

--
-- Name: COLUMN membership_purchases.payment_type; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.membership_purchases.payment_type IS '1=Card, 4=Apple Pay, 5=GPay';


--
-- Name: membership_purchases_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.membership_purchases_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.membership_purchases_id_seq OWNER TO postgres;

--
-- Name: membership_purchases_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.membership_purchases_id_seq OWNED BY public.membership_purchases.id;


--
-- Name: migrations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.migrations (
    id integer NOT NULL,
    migration character varying(255) NOT NULL,
    batch integer NOT NULL
);


ALTER TABLE public.migrations OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.migrations_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.migrations_id_seq OWNER TO postgres;

--
-- Name: migrations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.migrations_id_seq OWNED BY public.migrations.id;


--
-- Name: model_has_permissions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.model_has_permissions (
    permission_id bigint NOT NULL,
    model_type character varying(255) NOT NULL,
    model_id bigint NOT NULL
);


ALTER TABLE public.model_has_permissions OWNER TO postgres;

--
-- Name: model_has_roles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.model_has_roles (
    role_id bigint NOT NULL,
    model_type character varying(255) NOT NULL,
    model_id bigint NOT NULL
);


ALTER TABLE public.model_has_roles OWNER TO postgres;

--
-- Name: onboarding_options; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.onboarding_options (
    id bigint NOT NULL,
    question_id bigint NOT NULL,
    option_text character varying(255) NOT NULL,
    icon_image character varying(255),
    sort_order integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.onboarding_options OWNER TO postgres;

--
-- Name: onboarding_options_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.onboarding_options_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.onboarding_options_id_seq OWNER TO postgres;

--
-- Name: onboarding_options_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.onboarding_options_id_seq OWNED BY public.onboarding_options.id;


--
-- Name: onboarding_questions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.onboarding_questions (
    id bigint NOT NULL,
    question_text character varying(255) NOT NULL,
    question_type character varying(255) DEFAULT 'single_choice'::character varying NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    image character varying(255),
    description text
);


ALTER TABLE public.onboarding_questions OWNER TO postgres;

--
-- Name: COLUMN onboarding_questions.question_type; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.onboarding_questions.question_type IS 'single_choice, multiple_choice';


--
-- Name: onboarding_questions_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.onboarding_questions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.onboarding_questions_id_seq OWNER TO postgres;

--
-- Name: onboarding_questions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.onboarding_questions_id_seq OWNED BY public.onboarding_questions.id;


--
-- Name: password_reset_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.password_reset_tokens (
    email character varying(255) NOT NULL,
    token character varying(255) NOT NULL,
    created_at timestamp(0) without time zone
);


ALTER TABLE public.password_reset_tokens OWNER TO postgres;

--
-- Name: permissions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.permissions (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    guard_name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.permissions OWNER TO postgres;

--
-- Name: permissions_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.permissions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.permissions_id_seq OWNER TO postgres;

--
-- Name: permissions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.permissions_id_seq OWNED BY public.permissions.id;


--
-- Name: personal_access_tokens; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.personal_access_tokens (
    id bigint NOT NULL,
    tokenable_type character varying(255) NOT NULL,
    tokenable_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    token character varying(64) NOT NULL,
    abilities text,
    last_used_at timestamp(0) without time zone,
    expires_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.personal_access_tokens OWNER TO postgres;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.personal_access_tokens_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.personal_access_tokens_id_seq OWNER TO postgres;

--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.personal_access_tokens_id_seq OWNED BY public.personal_access_tokens.id;


--
-- Name: public_notifications; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.public_notifications (
    id bigint NOT NULL,
    title character varying(255),
    type character varying(255),
    image character varying(255),
    description text,
    company_ids text,
    user_ids text,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.public_notifications OWNER TO postgres;

--
-- Name: public_notifications_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.public_notifications_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.public_notifications_id_seq OWNER TO postgres;

--
-- Name: public_notifications_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.public_notifications_id_seq OWNED BY public.public_notifications.id;


--
-- Name: role_has_permissions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.role_has_permissions (
    permission_id bigint NOT NULL,
    role_id bigint NOT NULL
);


ALTER TABLE public.role_has_permissions OWNER TO postgres;

--
-- Name: roles; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.roles (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    guard_name character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.roles OWNER TO postgres;

--
-- Name: roles_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.roles_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.roles_id_seq OWNER TO postgres;

--
-- Name: roles_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.roles_id_seq OWNED BY public.roles.id;


--
-- Name: sessions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sessions (
    id character varying(255) NOT NULL,
    user_id bigint,
    ip_address character varying(45),
    user_agent text,
    payload text NOT NULL,
    last_activity integer NOT NULL
);


ALTER TABLE public.sessions OWNER TO postgres;

--
-- Name: settings; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.settings (
    id bigint NOT NULL,
    site_name character varying(255),
    site_email character varying(255),
    support_email character varying(255),
    contact_number character varying(255),
    address text,
    operating_hours text,
    facebook_link character varying(255),
    instagram_link character varying(255),
    linkedin_link character varying(255),
    twitter_link character varying(255),
    app_store_link character varying(255),
    play_store_link character varying(255),
    logo character varying(255),
    favicon character varying(255),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    plan_upgrade_discount_percentage numeric(5,2) DEFAULT '0'::numeric
);


ALTER TABLE public.settings OWNER TO postgres;

--
-- Name: settings_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.settings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.settings_id_seq OWNER TO postgres;

--
-- Name: settings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.settings_id_seq OWNED BY public.settings.id;


--
-- Name: sleep_hours; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.sleep_hours (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.sleep_hours OWNER TO postgres;

--
-- Name: sleep_hours_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.sleep_hours_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.sleep_hours_id_seq OWNER TO postgres;

--
-- Name: sleep_hours_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.sleep_hours_id_seq OWNED BY public.sleep_hours.id;


--
-- Name: special_occasions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.special_occasions (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    image character varying(255),
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.special_occasions OWNER TO postgres;

--
-- Name: special_occasions_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.special_occasions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.special_occasions_id_seq OWNER TO postgres;

--
-- Name: special_occasions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.special_occasions_id_seq OWNED BY public.special_occasions.id;


--
-- Name: taggables; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.taggables (
    tag_id bigint NOT NULL,
    taggable_id bigint NOT NULL,
    taggable_type character varying(255) NOT NULL
);


ALTER TABLE public.taggables OWNER TO postgres;

--
-- Name: tags; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tags (
    id bigint NOT NULL,
    name character varying(255) NOT NULL,
    slug character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.tags OWNER TO postgres;

--
-- Name: tags_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tags_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.tags_id_seq OWNER TO postgres;

--
-- Name: tags_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tags_id_seq OWNED BY public.tags.id;


--
-- Name: tai_chi_familiarities; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.tai_chi_familiarities (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.tai_chi_familiarities OWNER TO postgres;

--
-- Name: tai_chi_familiarities_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.tai_chi_familiarities_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.tai_chi_familiarities_id_seq OWNER TO postgres;

--
-- Name: tai_chi_familiarities_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.tai_chi_familiarities_id_seq OWNED BY public.tai_chi_familiarities.id;


--
-- Name: temp_membership_purchases; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.temp_membership_purchases (
    id bigint NOT NULL,
    membership_plan_id bigint NOT NULL,
    price numeric(15,2) NOT NULL,
    total numeric(15,2) NOT NULL,
    user_id bigint NOT NULL,
    company_id bigint,
    note text,
    status integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.temp_membership_purchases OWNER TO postgres;

--
-- Name: temp_membership_purchases_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.temp_membership_purchases_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.temp_membership_purchases_id_seq OWNER TO postgres;

--
-- Name: temp_membership_purchases_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.temp_membership_purchases_id_seq OWNED BY public.temp_membership_purchases.id;


--
-- Name: temp_users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.temp_users (
    id bigint NOT NULL,
    username character varying(255) NOT NULL,
    email character varying(255) NOT NULL,
    password character varying(255) NOT NULL,
    otp_code character varying(6),
    otp_expires_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    name character varying(255)
);


ALTER TABLE public.temp_users OWNER TO postgres;

--
-- Name: temp_users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.temp_users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.temp_users_id_seq OWNER TO postgres;

--
-- Name: temp_users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.temp_users_id_seq OWNED BY public.temp_users.id;


--
-- Name: training_frequencies; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.training_frequencies (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.training_frequencies OWNER TO postgres;

--
-- Name: training_frequencies_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.training_frequencies_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.training_frequencies_id_seq OWNER TO postgres;

--
-- Name: training_frequencies_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.training_frequencies_id_seq OWNED BY public.training_frequencies.id;


--
-- Name: user_notification_preferences; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.user_notification_preferences (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    new_offers boolean DEFAULT true NOT NULL,
    expiring_offers boolean DEFAULT true NOT NULL,
    membership_reminders boolean DEFAULT true NOT NULL,
    marketing_communications boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.user_notification_preferences OWNER TO postgres;

--
-- Name: user_notification_preferences_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.user_notification_preferences_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.user_notification_preferences_id_seq OWNER TO postgres;

--
-- Name: user_notification_preferences_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.user_notification_preferences_id_seq OWNED BY public.user_notification_preferences.id;


--
-- Name: user_onboarding_answers; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.user_onboarding_answers (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    question_id bigint NOT NULL,
    option_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.user_onboarding_answers OWNER TO postgres;

--
-- Name: user_onboarding_answers_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.user_onboarding_answers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.user_onboarding_answers_id_seq OWNER TO postgres;

--
-- Name: user_onboarding_answers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.user_onboarding_answers_id_seq OWNED BY public.user_onboarding_answers.id;


--
-- Name: user_onboardings; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.user_onboardings (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    gender smallint,
    target_zones json,
    avoid_training_zones json,
    height numeric(8,2),
    height_unit character varying(255),
    current_weight numeric(8,2),
    weight_unit character varying(255),
    target_weight numeric(8,2),
    age integer,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.user_onboardings OWNER TO postgres;

--
-- Name: COLUMN user_onboardings.gender; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.user_onboardings.gender IS '1-Male, 2-Female, 3-Others';


--
-- Name: user_onboardings_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.user_onboardings_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.user_onboardings_id_seq OWNER TO postgres;

--
-- Name: user_onboardings_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.user_onboardings_id_seq OWNED BY public.user_onboardings.id;


--
-- Name: users; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.users (
    id bigint NOT NULL,
    name character varying(255),
    email character varying(255),
    dial_code character varying(10),
    phone character varying(255),
    email_verified_at timestamp(0) without time zone,
    password character varying(255) NOT NULL,
    access_token character varying(255),
    user_device_token character varying(255),
    firebase_user_key character varying(255),
    status integer DEFAULT 1 NOT NULL,
    role integer DEFAULT 0 NOT NULL,
    remember_token character varying(100),
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    timezone character varying(100) DEFAULT 'Asia/Dubai'::character varying,
    year_of_establishment character varying(255),
    trade_licence text,
    user_image character varying(255),
    company_id integer DEFAULT 0 NOT NULL,
    user_code character varying(255),
    created_by integer DEFAULT 0 NOT NULL,
    two_factor_enabled integer DEFAULT 0 NOT NULL,
    device_type character varying(50),
    otp_code character varying(10),
    last_login_at timestamp(0) without time zone,
    username character varying(255),
    membership_plan_id bigint,
    membership_started_at date,
    membership_expiry_date date,
    membership_paid_amount numeric(15,2),
    delete_reason text,
    pending_email character varying(255),
    otp_expires_at timestamp(0) without time zone,
    device_model character varying(255),
    location_name character varying(255),
    latitude numeric(10,8),
    longitude numeric(11,8),
    vendor_user_id bigint,
    is_social integer DEFAULT 0 NOT NULL,
    user_cover_image character varying(255),
    send_public_notifications integer DEFAULT 1,
    send_renewal_reminder integer DEFAULT 1,
    send_new_voucher integer DEFAULT 1,
    voucher_expiry_reminder integer DEFAULT 1,
    body_type_id bigint,
    bothering_issues character varying(255),
    main_goals character varying(255),
    best_shape_id bigint,
    weight_change_id bigint,
    tai_chi_familiarity_id bigint,
    workout_preference_id bigint,
    training_frequency_id bigint,
    workout_duration_id bigint,
    water_intake_id bigint,
    energy_level_id bigint,
    sleep_hour_id bigint,
    special_occasion_id bigint,
    current_weight character varying(255),
    target_weight character varying(255),
    height character varying(255)
);


ALTER TABLE public.users OWNER TO postgres;

--
-- Name: COLUMN users.two_factor_enabled; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.users.two_factor_enabled IS '0=Disabled,1=Enabled';


--
-- Name: COLUMN users.device_type; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.users.device_type IS 'android,ios,web';


--
-- Name: users_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.users_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.users_id_seq OWNER TO postgres;

--
-- Name: users_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.users_id_seq OWNED BY public.users.id;


--
-- Name: vendor_branches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vendor_branches (
    id bigint NOT NULL,
    vendor_detail_id bigint NOT NULL,
    name character varying(255) NOT NULL,
    address text,
    latitude numeric(10,8),
    longitude numeric(11,8),
    status integer DEFAULT 1 NOT NULL,
    created_by bigint,
    updated_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.vendor_branches OWNER TO postgres;

--
-- Name: vendor_branches_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vendor_branches_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.vendor_branches_id_seq OWNER TO postgres;

--
-- Name: vendor_branches_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vendor_branches_id_seq OWNED BY public.vendor_branches.id;


--
-- Name: vendor_categories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vendor_categories (
    id bigint NOT NULL,
    vendor_detail_id bigint NOT NULL,
    category_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.vendor_categories OWNER TO postgres;

--
-- Name: vendor_categories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vendor_categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.vendor_categories_id_seq OWNER TO postgres;

--
-- Name: vendor_categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vendor_categories_id_seq OWNED BY public.vendor_categories.id;


--
-- Name: vendor_details; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vendor_details (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    business_name character varying(255) NOT NULL,
    business_description text,
    business_type_id bigint,
    vat_number character varying(255),
    contact_person_role character varying(255),
    address text,
    website character varying(255),
    social_media_links json,
    food_hygiene_rating character varying(255),
    documents text,
    status smallint DEFAULT '1'::smallint NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_at timestamp(0) without time zone,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    logo character varying(255),
    banner character varying(255),
    food_hygiene_rating_id bigint,
    need_for_approval smallint DEFAULT '1'::smallint NOT NULL,
    facebook_url character varying(255),
    instagram_url character varying(255),
    linkedin_url character varying(255),
    country_id bigint,
    company_registration_number character varying(255),
    tax_id character varying(255),
    pricing_service_catalogue character varying(255),
    certificate_of_incorporation character varying(255),
    proof_of_business_address character varying(255),
    government_photo_id character varying(255),
    food_hygiene_certificate character varying(255),
    public_liability_insurance character varying(255),
    trade_license character varying(255),
    halal_certification character varying(255)
);


ALTER TABLE public.vendor_details OWNER TO postgres;

--
-- Name: COLUMN vendor_details.need_for_approval; Type: COMMENT; Schema: public; Owner: postgres
--

COMMENT ON COLUMN public.vendor_details.need_for_approval IS '1=Pending Approval, 0=Approved';


--
-- Name: vendor_details_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vendor_details_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.vendor_details_id_seq OWNER TO postgres;

--
-- Name: vendor_details_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vendor_details_id_seq OWNED BY public.vendor_details.id;


--
-- Name: vendor_documents; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vendor_documents (
    id bigint NOT NULL,
    vendor_detail_id bigint NOT NULL,
    title character varying(255) NOT NULL,
    file_path character varying(255) NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.vendor_documents OWNER TO postgres;

--
-- Name: vendor_documents_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vendor_documents_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.vendor_documents_id_seq OWNER TO postgres;

--
-- Name: vendor_documents_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vendor_documents_id_seq OWNED BY public.vendor_documents.id;


--
-- Name: vendor_opening_hours; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vendor_opening_hours (
    id bigint NOT NULL,
    vendor_detail_id bigint NOT NULL,
    user_id bigint NOT NULL,
    day character varying(20) NOT NULL,
    start_time time(0) without time zone,
    end_time time(0) without time zone,
    is_closed boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.vendor_opening_hours OWNER TO postgres;

--
-- Name: vendor_opening_hours_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vendor_opening_hours_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.vendor_opening_hours_id_seq OWNER TO postgres;

--
-- Name: vendor_opening_hours_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vendor_opening_hours_id_seq OWNED BY public.vendor_opening_hours.id;


--
-- Name: voucher_branches; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.voucher_branches (
    id bigint NOT NULL,
    voucher_id bigint NOT NULL,
    vendor_branch_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.voucher_branches OWNER TO postgres;

--
-- Name: voucher_branches_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.voucher_branches_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.voucher_branches_id_seq OWNER TO postgres;

--
-- Name: voucher_branches_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.voucher_branches_id_seq OWNED BY public.voucher_branches.id;


--
-- Name: voucher_categories; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.voucher_categories (
    id bigint NOT NULL,
    voucher_id bigint NOT NULL,
    category_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.voucher_categories OWNER TO postgres;

--
-- Name: voucher_categories_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.voucher_categories_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.voucher_categories_id_seq OWNER TO postgres;

--
-- Name: voucher_categories_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.voucher_categories_id_seq OWNED BY public.voucher_categories.id;


--
-- Name: voucher_favorites; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.voucher_favorites (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    voucher_id bigint NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone
);


ALTER TABLE public.voucher_favorites OWNER TO postgres;

--
-- Name: voucher_favorites_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.voucher_favorites_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.voucher_favorites_id_seq OWNER TO postgres;

--
-- Name: voucher_favorites_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.voucher_favorites_id_seq OWNED BY public.voucher_favorites.id;


--
-- Name: voucher_redemption_codes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.voucher_redemption_codes (
    id bigint NOT NULL,
    voucher_id bigint NOT NULL,
    user_id bigint NOT NULL,
    code character varying(12) NOT NULL,
    bill_amount numeric(15,2) DEFAULT '0'::numeric NOT NULL,
    expires_at timestamp(0) without time zone NOT NULL,
    is_used boolean DEFAULT false NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    order_number character varying(20)
);


ALTER TABLE public.voucher_redemption_codes OWNER TO postgres;

--
-- Name: voucher_redemption_codes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.voucher_redemption_codes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.voucher_redemption_codes_id_seq OWNER TO postgres;

--
-- Name: voucher_redemption_codes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.voucher_redemption_codes_id_seq OWNED BY public.voucher_redemption_codes.id;


--
-- Name: voucher_redemptions; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.voucher_redemptions (
    id bigint NOT NULL,
    voucher_id bigint NOT NULL,
    user_id bigint NOT NULL,
    vendor_user_id bigint,
    bill_amount numeric(15,2),
    redeemed_at timestamp(0) without time zone DEFAULT CURRENT_TIMESTAMP NOT NULL,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    voucher_title character varying(255),
    offer_type character varying(255),
    discount_value numeric(15,2),
    per_piece_price numeric(15,2),
    qr_code_string text,
    amount_saved numeric(15,2),
    order_number character varying(20)
);


ALTER TABLE public.voucher_redemptions OWNER TO postgres;

--
-- Name: voucher_redemptions_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.voucher_redemptions_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.voucher_redemptions_id_seq OWNER TO postgres;

--
-- Name: voucher_redemptions_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.voucher_redemptions_id_seq OWNED BY public.voucher_redemptions.id;


--
-- Name: vouchers; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.vouchers (
    id bigint NOT NULL,
    user_id bigint NOT NULL,
    vendor_detail_id bigint NOT NULL,
    title character varying(255) NOT NULL,
    description text NOT NULL,
    terms_and_conditions text NOT NULL,
    offer_type character varying(50) NOT NULL,
    discount_value numeric(10,2),
    total_count integer,
    used_count integer DEFAULT 0 NOT NULL,
    expiry_date timestamp(0) without time zone,
    status smallint DEFAULT '1'::smallint NOT NULL,
    created_by bigint,
    updated_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone,
    image character varying(255),
    per_piece_price numeric(15,2),
    is_trending boolean DEFAULT false NOT NULL,
    is_featured boolean DEFAULT false NOT NULL,
    voucher_limit_type character varying(255),
    per_user_limit integer,
    start_date date,
    min_validity_months integer DEFAULT 3 NOT NULL,
    average_saving_amount character varying(255) DEFAULT '200'::character varying
);


ALTER TABLE public.vouchers OWNER TO postgres;

--
-- Name: vouchers_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.vouchers_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.vouchers_id_seq OWNER TO postgres;

--
-- Name: vouchers_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.vouchers_id_seq OWNED BY public.vouchers.id;


--
-- Name: water_intakes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.water_intakes (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.water_intakes OWNER TO postgres;

--
-- Name: water_intakes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.water_intakes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.water_intakes_id_seq OWNER TO postgres;

--
-- Name: water_intakes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.water_intakes_id_seq OWNED BY public.water_intakes.id;


--
-- Name: weight_changes; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.weight_changes (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.weight_changes OWNER TO postgres;

--
-- Name: weight_changes_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.weight_changes_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.weight_changes_id_seq OWNER TO postgres;

--
-- Name: weight_changes_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.weight_changes_id_seq OWNED BY public.weight_changes.id;


--
-- Name: workout_durations; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.workout_durations (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.workout_durations OWNER TO postgres;

--
-- Name: workout_durations_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.workout_durations_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.workout_durations_id_seq OWNER TO postgres;

--
-- Name: workout_durations_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.workout_durations_id_seq OWNED BY public.workout_durations.id;


--
-- Name: workout_preferences; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.workout_preferences (
    id bigint NOT NULL,
    title character varying(255) NOT NULL,
    status smallint DEFAULT '1'::smallint NOT NULL,
    sort_order integer DEFAULT 0 NOT NULL,
    created_by bigint,
    updated_by bigint,
    deleted_by bigint,
    created_at timestamp(0) without time zone,
    updated_at timestamp(0) without time zone,
    deleted_at timestamp(0) without time zone
);


ALTER TABLE public.workout_preferences OWNER TO postgres;

--
-- Name: workout_preferences_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.workout_preferences_id_seq
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.workout_preferences_id_seq OWNER TO postgres;

--
-- Name: workout_preferences_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.workout_preferences_id_seq OWNED BY public.workout_preferences.id;


--
-- Name: admin_activity_logs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin_activity_logs ALTER COLUMN id SET DEFAULT nextval('public.admin_activity_logs_id_seq'::regclass);


--
-- Name: banners id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.banners ALTER COLUMN id SET DEFAULT nextval('public.banners_id_seq'::regclass);


--
-- Name: best_shapes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.best_shapes ALTER COLUMN id SET DEFAULT nextval('public.best_shapes_id_seq'::regclass);


--
-- Name: body_types id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.body_types ALTER COLUMN id SET DEFAULT nextval('public.body_types_id_seq'::regclass);


--
-- Name: bothering_issues id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bothering_issues ALTER COLUMN id SET DEFAULT nextval('public.bothering_issues_id_seq'::regclass);


--
-- Name: business_types id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.business_types ALTER COLUMN id SET DEFAULT nextval('public.business_types_id_seq'::regclass);


--
-- Name: categories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categories ALTER COLUMN id SET DEFAULT nextval('public.categories_id_seq'::regclass);


--
-- Name: cms_pages id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cms_pages ALTER COLUMN id SET DEFAULT nextval('public.cms_pages_id_seq'::regclass);


--
-- Name: contact_us id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.contact_us ALTER COLUMN id SET DEFAULT nextval('public.contact_us_id_seq'::regclass);


--
-- Name: countries id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.countries ALTER COLUMN id SET DEFAULT nextval('public.countries_id_seq'::regclass);


--
-- Name: energy_levels id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.energy_levels ALTER COLUMN id SET DEFAULT nextval('public.energy_levels_id_seq'::regclass);


--
-- Name: failed_jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs ALTER COLUMN id SET DEFAULT nextval('public.failed_jobs_id_seq'::regclass);


--
-- Name: faqs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.faqs ALTER COLUMN id SET DEFAULT nextval('public.faqs_id_seq'::regclass);


--
-- Name: food_hygiene_ratings id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.food_hygiene_ratings ALTER COLUMN id SET DEFAULT nextval('public.food_hygiene_ratings_id_seq'::regclass);


--
-- Name: home_section_vouchers id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.home_section_vouchers ALTER COLUMN id SET DEFAULT nextval('public.home_section_vouchers_id_seq'::regclass);


--
-- Name: home_sections id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.home_sections ALTER COLUMN id SET DEFAULT nextval('public.home_sections_id_seq'::regclass);


--
-- Name: jobs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs ALTER COLUMN id SET DEFAULT nextval('public.jobs_id_seq'::regclass);


--
-- Name: main_goals id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.main_goals ALTER COLUMN id SET DEFAULT nextval('public.main_goals_id_seq'::regclass);


--
-- Name: membership_plan_categories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.membership_plan_categories ALTER COLUMN id SET DEFAULT nextval('public.membership_plan_categories_id_seq'::regclass);


--
-- Name: membership_plans id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.membership_plans ALTER COLUMN id SET DEFAULT nextval('public.membership_plans_id_seq'::regclass);


--
-- Name: membership_purchases id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.membership_purchases ALTER COLUMN id SET DEFAULT nextval('public.membership_purchases_id_seq'::regclass);


--
-- Name: migrations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations ALTER COLUMN id SET DEFAULT nextval('public.migrations_id_seq'::regclass);


--
-- Name: onboarding_options id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.onboarding_options ALTER COLUMN id SET DEFAULT nextval('public.onboarding_options_id_seq'::regclass);


--
-- Name: onboarding_questions id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.onboarding_questions ALTER COLUMN id SET DEFAULT nextval('public.onboarding_questions_id_seq'::regclass);


--
-- Name: permissions id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.permissions ALTER COLUMN id SET DEFAULT nextval('public.permissions_id_seq'::regclass);


--
-- Name: personal_access_tokens id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens ALTER COLUMN id SET DEFAULT nextval('public.personal_access_tokens_id_seq'::regclass);


--
-- Name: public_notifications id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.public_notifications ALTER COLUMN id SET DEFAULT nextval('public.public_notifications_id_seq'::regclass);


--
-- Name: roles id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles ALTER COLUMN id SET DEFAULT nextval('public.roles_id_seq'::regclass);


--
-- Name: settings id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.settings ALTER COLUMN id SET DEFAULT nextval('public.settings_id_seq'::regclass);


--
-- Name: sleep_hours id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sleep_hours ALTER COLUMN id SET DEFAULT nextval('public.sleep_hours_id_seq'::regclass);


--
-- Name: special_occasions id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.special_occasions ALTER COLUMN id SET DEFAULT nextval('public.special_occasions_id_seq'::regclass);


--
-- Name: tags id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tags ALTER COLUMN id SET DEFAULT nextval('public.tags_id_seq'::regclass);


--
-- Name: tai_chi_familiarities id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tai_chi_familiarities ALTER COLUMN id SET DEFAULT nextval('public.tai_chi_familiarities_id_seq'::regclass);


--
-- Name: temp_membership_purchases id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.temp_membership_purchases ALTER COLUMN id SET DEFAULT nextval('public.temp_membership_purchases_id_seq'::regclass);


--
-- Name: temp_users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.temp_users ALTER COLUMN id SET DEFAULT nextval('public.temp_users_id_seq'::regclass);


--
-- Name: training_frequencies id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.training_frequencies ALTER COLUMN id SET DEFAULT nextval('public.training_frequencies_id_seq'::regclass);


--
-- Name: user_notification_preferences id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_notification_preferences ALTER COLUMN id SET DEFAULT nextval('public.user_notification_preferences_id_seq'::regclass);


--
-- Name: user_onboarding_answers id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboarding_answers ALTER COLUMN id SET DEFAULT nextval('public.user_onboarding_answers_id_seq'::regclass);


--
-- Name: user_onboardings id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboardings ALTER COLUMN id SET DEFAULT nextval('public.user_onboardings_id_seq'::regclass);


--
-- Name: users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users ALTER COLUMN id SET DEFAULT nextval('public.users_id_seq'::regclass);


--
-- Name: vendor_branches id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_branches ALTER COLUMN id SET DEFAULT nextval('public.vendor_branches_id_seq'::regclass);


--
-- Name: vendor_categories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_categories ALTER COLUMN id SET DEFAULT nextval('public.vendor_categories_id_seq'::regclass);


--
-- Name: vendor_details id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_details ALTER COLUMN id SET DEFAULT nextval('public.vendor_details_id_seq'::regclass);


--
-- Name: vendor_documents id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_documents ALTER COLUMN id SET DEFAULT nextval('public.vendor_documents_id_seq'::regclass);


--
-- Name: vendor_opening_hours id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_opening_hours ALTER COLUMN id SET DEFAULT nextval('public.vendor_opening_hours_id_seq'::regclass);


--
-- Name: voucher_branches id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_branches ALTER COLUMN id SET DEFAULT nextval('public.voucher_branches_id_seq'::regclass);


--
-- Name: voucher_categories id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_categories ALTER COLUMN id SET DEFAULT nextval('public.voucher_categories_id_seq'::regclass);


--
-- Name: voucher_favorites id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_favorites ALTER COLUMN id SET DEFAULT nextval('public.voucher_favorites_id_seq'::regclass);


--
-- Name: voucher_redemption_codes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemption_codes ALTER COLUMN id SET DEFAULT nextval('public.voucher_redemption_codes_id_seq'::regclass);


--
-- Name: voucher_redemptions id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemptions ALTER COLUMN id SET DEFAULT nextval('public.voucher_redemptions_id_seq'::regclass);


--
-- Name: vouchers id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vouchers ALTER COLUMN id SET DEFAULT nextval('public.vouchers_id_seq'::regclass);


--
-- Name: water_intakes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.water_intakes ALTER COLUMN id SET DEFAULT nextval('public.water_intakes_id_seq'::regclass);


--
-- Name: weight_changes id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.weight_changes ALTER COLUMN id SET DEFAULT nextval('public.weight_changes_id_seq'::regclass);


--
-- Name: workout_durations id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.workout_durations ALTER COLUMN id SET DEFAULT nextval('public.workout_durations_id_seq'::regclass);


--
-- Name: workout_preferences id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.workout_preferences ALTER COLUMN id SET DEFAULT nextval('public.workout_preferences_id_seq'::regclass);


--
-- Data for Name: admin_activity_logs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.admin_activity_logs (id, user_id, action, ip_address, user_agent, created_at, updated_at) FROM stdin;
1	1	Login	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36	2026-06-05 05:55:37	2026-06-05 05:55:37
\.


--
-- Data for Name: banners; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.banners (id, title, subtitle, tagline, image, link_type, voucher_id, vendor_detail_id, external_url, status, sort_order, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: best_shapes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.best_shapes (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	less than one year	1	0	1	\N	\N	2026-06-05 07:00:28	2026-06-05 07:00:28	\N
2	Slim	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: body_types; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.body_types (id, title, image, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	Skinny	17806418126a2270147bd43.png	1	0	1	1	\N	2026-06-05 06:43:33	2026-06-05 06:47:19	\N
2	Average	\N	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: bothering_issues; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.bothering_issues (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	Tension in the body	1	0	1	\N	\N	2026-06-05 06:53:46	2026-06-05 06:53:46	\N
2	stress and anxity	1	0	1	\N	\N	2026-06-05 06:54:07	2026-06-05 06:54:07	\N
3	Back Pain	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: business_types; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.business_types (id, title, status, created_by, updated_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
\.


--
-- Data for Name: cache_locks; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache_locks (key, owner, expiration) FROM stdin;
\.


--
-- Data for Name: categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.categories (id, title, description, status, created_by, updated_by, deleted_at, created_at, updated_at, image, icon) FROM stdin;
\.


--
-- Data for Name: cms_pages; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cms_pages (id, title, slug, description, status, created_by, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: contact_us; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.contact_us (id, name, email, subject, message, phone, business_type, vat_number, business_address, is_read, admin_notes, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: countries; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.countries (id, name, prefix, dial_code, active, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: energy_levels; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.energy_levels (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	Remains stedy	1	0	1	\N	\N	2026-06-05 07:23:37	2026-06-05 07:23:37	\N
2	Moderate	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: failed_jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.failed_jobs (id, uuid, connection, queue, payload, exception, failed_at) FROM stdin;
\.


--
-- Data for Name: faqs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.faqs (id, question, answer, sort_order, status, created_at, updated_at, deleted_at, type) FROM stdin;
\.


--
-- Data for Name: food_hygiene_ratings; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.food_hygiene_ratings (id, title, rating_value, description, status, created_by, updated_by, deleted_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: home_section_vouchers; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.home_section_vouchers (id, home_section_id, voucher_id, sort_order, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: home_sections; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.home_sections (id, title, type, category_id, sort_order, status, created_by, updated_by, created_at, updated_at, deleted_at, icon) FROM stdin;
\.


--
-- Data for Name: job_batches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.job_batches (id, name, total_jobs, pending_jobs, failed_jobs, failed_job_ids, options, cancelled_at, created_at, finished_at) FROM stdin;
\.


--
-- Data for Name: jobs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.jobs (id, queue, payload, attempts, reserved_at, available_at, created_at) FROM stdin;
\.


--
-- Data for Name: main_goals; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.main_goals (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	weight loss	1	0	1	\N	\N	2026-06-05 06:54:33	2026-06-05 06:54:33	\N
2	Weight Loss	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: membership_plan_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.membership_plan_categories (id, membership_plan_id, category_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: membership_plans; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.membership_plans (id, title, subtitle, description, price, no_of_days, icon_image, status, created_by, updated_by, deleted_at, created_at, updated_at, trial_days) FROM stdin;
\.


--
-- Data for Name: membership_purchases; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.membership_purchases (id, membership_plan_id, purchase_code, price, total, user_id, company_id, note, payment_type, payment_response, is_paid, status, created_by, updated_by, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: migrations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.migrations (id, migration, batch) FROM stdin;
1	0001_01_01_000000_create_users_table	1
2	0001_01_01_000001_create_cache_table	1
3	0001_01_01_000002_create_jobs_table	1
4	2025_04_25_161200_create_permission_tables	1
5	2025_04_25_162700_create_admin_activity_logs_table	1
6	2025_04_28_163804_create_countries_table	1
7	2025_04_29_174907_create_personal_access_tokens_table	1
8	2025_12_08_000002_add_timezone_to_users_table	1
9	2025_12_08_084955_alter_add_new_fields_to_users	1
10	2025_12_08_101405_alter_add_created_by_to_users	1
11	2025_12_10_115653_alter_add_fileds_to_users	1
12	2025_12_15_054142_alter_add_last_login_at_to_users	1
13	2026_01_06_105500_create_cms_pages_table	1
14	2026_01_31_063657_create_categories_table	1
15	2026_01_31_064209_remove_slug_from_categories_table	1
16	2026_01_31_070150_create_membership_plans_table	1
17	2026_01_31_070252_create_membership_plan_categories_table	1
18	2026_01_31_072735_create_business_types_table	1
19	2026_01_31_085049_add_username_to_users_table	1
20	2026_01_31_085124_create_vendor_details_table	1
21	2026_01_31_085159_create_vendor_categories_table	1
22	2026_01_31_085238_create_vendor_opening_hours_table	1
23	2026_01_31_090807_create_vendor_documents_table	1
24	2026_01_31_100156_create_vouchers_table	1
25	2026_01_31_100257_create_voucher_categories_table	1
26	2026_02_02_080541_add_image_to_categories_table	1
27	2026_02_02_081639_add_image_to_vouchers_table	1
28	2026_02_02_090726_create_temp_users_table	1
29	2026_02_02_095748_add_name_to_temp_users_table	1
30	2026_02_02_110557_add_membership_plan_id_to_users_table	1
31	2026_02_02_113847_create_temp_membership_purchases_table	1
32	2026_02_02_113937_create_membership_purchases_table	1
33	2026_02_02_115443_add_membership_dates_to_users_table	1
34	2026_02_02_120934_add_membership_paid_amount_to_users_table	1
35	2026_02_02_125002_create_vendor_branches_table	1
36	2026_02_02_130446_create_voucher_branches_table	1
37	2026_02_03_052234_create_voucher_favorites_table	1
38	2026_02_03_083823_add_logo_and_banner_to_vendor_details_table	1
39	2026_02_04_054503_add_per_piece_price_to_vouchers_table	1
40	2026_02_04_065720_create_voucher_redemptions_table	1
41	2026_02_04_070300_add_snapshot_fields_to_voucher_redemptions_table	1
42	2026_02_04_074056_create_voucher_redemption_codes_table	1
43	2026_02_05_050955_create_user_notification_preferences_table	1
44	2026_02_05_051751_add_delete_reason_to_users_table	1
45	2026_02_05_052547_add_pending_email_to_users_table	1
46	2026_02_05_062213_add_is_trending_to_vouchers_table	1
47	2026_02_05_063855_add_device_and_location_to_users_table	1
48	2026_02_05_065349_create_banners_table	1
49	2026_02_05_070641_add_is_featured_to_vouchers_table	1
50	2026_02_05_071739_create_home_sections_table	1
51	2026_02_05_071815_create_home_section_vouchers_table	1
52	2026_02_05_074717_add_order_number_to_redemption_tables	1
53	2026_02_05_100725_create_settings_table	1
54	2026_02_06_024039_add_icon_to_categories_table	1
55	2026_02_06_111024_add_icon_to_home_sections_table	1
56	2026_02_09_052959_create_food_hygiene_ratings_table	1
57	2026_02_09_053418_add_food_hygiene_rating_id_and_need_for_approval_to_vendor_details	1
58	2026_02_09_081809_add_vendor_user_id_to_users_table	1
59	2026_02_09_115528_create_contact_us_table	1
60	2026_02_09_122450_create_faqs_table	1
61	2026_02_11_111600_add_social_media_urls_to_vendor_details	1
62	2026_02_12_040549_add_registration_fields_to_vendor_details_table	1
63	2026_02_14_071758_alter_add_is_social_to_users	1
64	2026_04_28_093707_update_vouchers_add_limit_and_schedule_fields	1
65	2026_04_28_093708_update_faqs_add_type_field	1
66	2026_04_28_093709_update_user_add_cover_image_field	1
67	2026_04_28_093710_update_notifications_table	1
68	2026_04_28_093711_update_user_add_notification_fields	1
69	2026_04_28_093712_update_vouchers_add_saving_amount_field	1
70	2026_05_11_040821_create_tags_table	1
71	2026_05_13_164500_add_plan_upgrade_discount_percentage_to_settings_table	1
72	2026_06_05_055513_add_trial_days_to_membership_plans_table	2
73	2026_06_05_055514_create_user_onboardings_table	2
74	2026_06_05_055515_create_onboarding_questions_table	3
75	2026_06_05_055516_create_onboarding_options_table	3
76	2026_06_05_055517_create_user_onboarding_answers_table	3
77	2026_06_05_062018_add_image_and_description_to_onboarding_questions_table	4
78	2026_06_05_063815_create_body_types_table	5
79	2026_06_05_064831_create_bothering_issues_table	6
80	2026_06_05_064832_create_main_goals_table	6
81	2026_06_05_065509_create_best_shapes_table	7
82	2026_06_05_065510_create_weight_changes_table	7
83	2026_06_05_070138_create_tai_chi_familiarities_table	8
84	2026_06_05_070138_create_workout_preferences_table	8
85	2026_06_05_070718_create_training_frequencies_table	9
86	2026_06_05_070719_create_workout_durations_table	9
87	2026_06_05_071320_create_energy_levels_table	10
88	2026_06_05_071320_create_water_intakes_table	10
89	2026_06_05_071321_create_sleep_hours_table	10
90	2026_06_05_072443_create_special_occasions_table	11
91	2026_06_05_074058_add_onboarding_fields_to_users_table	12
92	2026_06_05_083451_add_weights_to_users_table	13
\.


--
-- Data for Name: model_has_permissions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.model_has_permissions (permission_id, model_type, model_id) FROM stdin;
\.


--
-- Data for Name: model_has_roles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.model_has_roles (role_id, model_type, model_id) FROM stdin;
\.


--
-- Data for Name: onboarding_options; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.onboarding_options (id, question_id, option_text, icon_image, sort_order, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: onboarding_questions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.onboarding_questions (id, question_text, question_type, status, sort_order, created_at, updated_at, image, description) FROM stdin;
\.


--
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
\.


--
-- Data for Name: permissions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.permissions (id, name, guard_name, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: personal_access_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.personal_access_tokens (id, tokenable_type, tokenable_id, name, token, abilities, last_used_at, expires_at, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: public_notifications; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.public_notifications (id, title, type, image, description, company_ids, user_ids, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: role_has_permissions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.role_has_permissions (permission_id, role_id) FROM stdin;
\.


--
-- Data for Name: roles; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.roles (id, name, guard_name, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
hPwm89LAbvX02aBmcJL0aYtdOOSzDi2IYBQav3Ex	1	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36	YTo0OntzOjY6Il90b2tlbiI7czo0MDoibFBwMmFzdFZIMVl4aWxhOGdWOUUxeGFBMkZmYzN1bmRlalRDcWtlRyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6OTAwMS9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==	1780653534
\.


--
-- Data for Name: settings; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.settings (id, site_name, site_email, support_email, contact_number, address, operating_hours, facebook_link, instagram_link, linkedin_link, twitter_link, app_store_link, play_store_link, logo, favicon, created_at, updated_at, plan_upgrade_discount_percentage) FROM stdin;
1	TaiChin	info@taichin.com	support@taichi.com	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	2026-06-05 05:54:33	2026-06-05 09:27:13	0.00
\.


--
-- Data for Name: sleep_hours; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sleep_hours (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	Fever than 5 hours	1	0	1	\N	\N	2026-06-05 07:24:01	2026-06-05 07:24:01	\N
2	sad	1	0	1	\N	\N	2026-06-05 07:34:42	2026-06-05 07:34:42	\N
3	8 Hours	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: special_occasions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.special_occasions (id, title, image, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	test	17806450576a227cc13d7e0.jpg	1	0	1	\N	\N	2026-06-05 07:37:38	2026-06-05 07:37:38	\N
2	Vacation	\N	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: taggables; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.taggables (tag_id, taggable_id, taggable_type) FROM stdin;
\.


--
-- Data for Name: tags; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tags (id, name, slug, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: tai_chi_familiarities; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.tai_chi_familiarities (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	Yes i have tried	1	0	1	\N	\N	2026-06-05 07:06:05	2026-06-05 07:06:05	\N
2	Beginner	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: temp_membership_purchases; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.temp_membership_purchases (id, membership_plan_id, price, total, user_id, company_id, note, status, created_by, updated_by, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: temp_users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.temp_users (id, username, email, password, otp_code, otp_expires_at, created_at, updated_at, name) FROM stdin;
\.


--
-- Data for Name: training_frequencies; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.training_frequencies (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	1-2 times a week	1	0	1	\N	\N	2026-06-05 07:12:33	2026-06-05 07:12:33	\N
2	3 Days a week	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: user_notification_preferences; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.user_notification_preferences (id, user_id, new_offers, expiring_offers, membership_reminders, marketing_communications, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: user_onboarding_answers; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.user_onboarding_answers (id, user_id, question_id, option_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: user_onboardings; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.user_onboardings (id, user_id, gender, target_zones, avoid_training_zones, height, height_unit, current_weight, weight_unit, target_weight, age, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, dial_code, phone, email_verified_at, password, access_token, user_device_token, firebase_user_key, status, role, remember_token, created_at, updated_at, deleted_at, timezone, year_of_establishment, trade_licence, user_image, company_id, user_code, created_by, two_factor_enabled, device_type, otp_code, last_login_at, username, membership_plan_id, membership_started_at, membership_expiry_date, membership_paid_amount, delete_reason, pending_email, otp_expires_at, device_model, location_name, latitude, longitude, vendor_user_id, is_social, user_cover_image, send_public_notifications, send_renewal_reminder, send_new_voucher, voucher_expiry_reminder, body_type_id, bothering_issues, main_goals, best_shape_id, weight_change_id, tai_chi_familiarity_id, workout_preference_id, training_frequency_id, workout_duration_id, water_intake_id, energy_level_id, sleep_hour_id, special_occasion_id, current_weight, target_weight, height) FROM stdin;
1	Admin	admin@admin.com	\N	\N	2026-06-05 05:55:33	$2y$12$mQDIHq95yzooup7Ol7vJteZEFeF2Pr5zySKw4PxKFcHfdWAhcQkem	\N	\N	\N	1	1	\N	2026-06-05 05:55:33	2026-06-05 05:55:33	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
8	Dr. Raheem Rowe	GpaB8NLeqVi/O9dRtELApiSWHM23HbXnDFfyP5IEAZY=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	QFNXmqK0Oa	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	1	2	1	2	1	1	2	1	2	1	1	2	1	81	59	175
9	Jewell Hartmann	wi+1ppi0sEJdrYS4XpLwwVWdbqkQ6EXO1HT3XvgUYmk=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	O64VI77iTo	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	1	2	1	2	1	1	1	1	1	2	1	2	2	70	64	177
10	Tyrel Turner	+HbaMC5xfNGSIIIbh1aUVROuD/erKE7Gkm0t+benJ9M=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	dwnbsUK5pK	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	2	3	1	1	2	2	1	1	2	1	1	2	2	97	51	152
11	Casandra Hackett	nKjgdsZYLIjKr7vbi3sBB9pEKsBzc38XcvCZYsEAwRU=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	v9RKbVE8fi	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	2	3	1	1	2	1	1	2	2	2	1	3	2	76	66	171
2	Eddie O'Conner	J2+Oi9XBkt4Bq3/xUShHVjBI1iQXFhdjdkttVsTQO+c=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	7sj4OK8nE2	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	1	3	1	2	2	1	1	1	2	2	1	1	2	92	76	159
3	Mrs. Lesly Kihn	nwtMaX2j6yIqR59fLEJFrtA13Wdw1aHGQ6ErgYLsp70=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	eMayA9yTUp	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	1	3	2	2	1	2	2	2	2	2	2	2	1	75	64	165
4	Adan Walsh I	cVT2gmEp/n9KLJ6UVF5JEPiVKq7GnRQYUr0oma1ZdHI=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	GGuLjOnrKX	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	1	2	2	1	1	1	1	1	1	1	2	2	2	87	73	171
5	Ellie Kassulke	Y9by0cQK44Ny51bX4rGBEpocBDCXv++Hwms4Q9+Bi+4=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	AT194Rl9ZP	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	2	1	1	1	2	1	2	1	2	1	2	3	2	92	54	156
6	Aron Morissette	B0lIu/Srwfga+W4OR6ZFVxLREgujZ9fGWXzTzn7NPRM=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	p8rP98Srn3	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	2	3	2	1	1	1	1	2	2	2	2	3	1	80	58	187
7	Dr. Gabriel Price	nGw9mVNn9NiL0HorYtu6u8IvPcgsnOmakRcskJvIDTA=	\N	\N	2026-06-05 07:42:07	$2y$12$nnHmMdDHnE3l/LbN8qjtpOwySWc0gmx0dcFseT/x1zaagGhrWJ.Y2	\N	\N	\N	1	3	HzfI33KOC3	2026-06-05 07:42:08	2026-06-05 08:49:23	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1	1	2	1	1	1	2	2	1	2	2	1	3	2	73	66	183
\.


--
-- Data for Name: vendor_branches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_branches (id, vendor_detail_id, name, address, latitude, longitude, status, created_by, updated_by, created_at, updated_at, deleted_at) FROM stdin;
\.


--
-- Data for Name: vendor_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_categories (id, vendor_detail_id, category_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: vendor_details; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_details (id, user_id, business_name, business_description, business_type_id, vat_number, contact_person_role, address, website, social_media_links, food_hygiene_rating, documents, status, created_by, updated_by, deleted_at, created_at, updated_at, logo, banner, food_hygiene_rating_id, need_for_approval, facebook_url, instagram_url, linkedin_url, country_id, company_registration_number, tax_id, pricing_service_catalogue, certificate_of_incorporation, proof_of_business_address, government_photo_id, food_hygiene_certificate, public_liability_insurance, trade_license, halal_certification) FROM stdin;
\.


--
-- Data for Name: vendor_documents; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_documents (id, vendor_detail_id, title, file_path, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: vendor_opening_hours; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_opening_hours (id, vendor_detail_id, user_id, day, start_time, end_time, is_closed, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: voucher_branches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_branches (id, voucher_id, vendor_branch_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: voucher_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_categories (id, voucher_id, category_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: voucher_favorites; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_favorites (id, user_id, voucher_id, created_at, updated_at) FROM stdin;
\.


--
-- Data for Name: voucher_redemption_codes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_redemption_codes (id, voucher_id, user_id, code, bill_amount, expires_at, is_used, created_at, updated_at, order_number) FROM stdin;
\.


--
-- Data for Name: voucher_redemptions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_redemptions (id, voucher_id, user_id, vendor_user_id, bill_amount, redeemed_at, created_at, updated_at, deleted_at, voucher_title, offer_type, discount_value, per_piece_price, qr_code_string, amount_saved, order_number) FROM stdin;
\.


--
-- Data for Name: vouchers; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vouchers (id, user_id, vendor_detail_id, title, description, terms_and_conditions, offer_type, discount_value, total_count, used_count, expiry_date, status, created_by, updated_by, created_at, updated_at, deleted_at, image, per_piece_price, is_trending, is_featured, voucher_limit_type, per_user_limit, start_date, min_validity_months, average_saving_amount) FROM stdin;
\.


--
-- Data for Name: water_intakes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.water_intakes (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	i only drink tea and cofee	1	0	1	\N	\N	2026-06-05 07:22:25	2026-06-05 07:22:25	\N
2	2 Liters	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: weight_changes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.weight_changes (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	i gain and loss eaily	1	0	1	\N	\N	2026-06-05 07:00:57	2026-06-05 07:00:57	\N
2	Lose 5 lbs	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: workout_durations; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.workout_durations (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	10 - 20 min	1	0	1	\N	\N	2026-06-05 07:12:59	2026-06-05 07:12:59	\N
2	30 mins	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Data for Name: workout_preferences; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.workout_preferences (id, title, status, sort_order, created_by, updated_by, deleted_by, created_at, updated_at, deleted_at) FROM stdin;
1	Keep it light and easy	1	1	1	1	\N	2026-06-05 07:06:34	2026-06-05 07:06:43	\N
2	Home	1	0	\N	\N	\N	2026-06-05 07:43:55	2026-06-05 07:43:55	\N
\.


--
-- Name: admin_activity_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.admin_activity_logs_id_seq', 1, true);


--
-- Name: banners_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.banners_id_seq', 1, false);


--
-- Name: best_shapes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.best_shapes_id_seq', 2, true);


--
-- Name: body_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.body_types_id_seq', 2, true);


--
-- Name: bothering_issues_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.bothering_issues_id_seq', 3, true);


--
-- Name: business_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.business_types_id_seq', 1, false);


--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.categories_id_seq', 1, false);


--
-- Name: cms_pages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.cms_pages_id_seq', 1, false);


--
-- Name: contact_us_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.contact_us_id_seq', 1, false);


--
-- Name: countries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.countries_id_seq', 1, false);


--
-- Name: energy_levels_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.energy_levels_id_seq', 2, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: faqs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.faqs_id_seq', 1, false);


--
-- Name: food_hygiene_ratings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_hygiene_ratings_id_seq', 1, false);


--
-- Name: home_section_vouchers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.home_section_vouchers_id_seq', 1, false);


--
-- Name: home_sections_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.home_sections_id_seq', 1, false);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: main_goals_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.main_goals_id_seq', 2, true);


--
-- Name: membership_plan_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.membership_plan_categories_id_seq', 1, false);


--
-- Name: membership_plans_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.membership_plans_id_seq', 1, false);


--
-- Name: membership_purchases_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.membership_purchases_id_seq', 1, false);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 92, true);


--
-- Name: onboarding_options_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.onboarding_options_id_seq', 3, true);


--
-- Name: onboarding_questions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.onboarding_questions_id_seq', 2, true);


--
-- Name: permissions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.permissions_id_seq', 1, false);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 1, false);


--
-- Name: public_notifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.public_notifications_id_seq', 1, false);


--
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.roles_id_seq', 1, false);


--
-- Name: settings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.settings_id_seq', 1, true);


--
-- Name: sleep_hours_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.sleep_hours_id_seq', 3, true);


--
-- Name: special_occasions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.special_occasions_id_seq', 2, true);


--
-- Name: tags_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tags_id_seq', 1, false);


--
-- Name: tai_chi_familiarities_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.tai_chi_familiarities_id_seq', 2, true);


--
-- Name: temp_membership_purchases_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.temp_membership_purchases_id_seq', 1, false);


--
-- Name: temp_users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.temp_users_id_seq', 1, false);


--
-- Name: training_frequencies_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.training_frequencies_id_seq', 2, true);


--
-- Name: user_notification_preferences_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_notification_preferences_id_seq', 1, false);


--
-- Name: user_onboarding_answers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_onboarding_answers_id_seq', 1, false);


--
-- Name: user_onboardings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_onboardings_id_seq', 1, false);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 11, true);


--
-- Name: vendor_branches_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_branches_id_seq', 1, false);


--
-- Name: vendor_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_categories_id_seq', 1, false);


--
-- Name: vendor_details_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_details_id_seq', 1, false);


--
-- Name: vendor_documents_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_documents_id_seq', 1, false);


--
-- Name: vendor_opening_hours_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_opening_hours_id_seq', 1, false);


--
-- Name: voucher_branches_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_branches_id_seq', 1, false);


--
-- Name: voucher_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_categories_id_seq', 1, false);


--
-- Name: voucher_favorites_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_favorites_id_seq', 1, false);


--
-- Name: voucher_redemption_codes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_redemption_codes_id_seq', 1, false);


--
-- Name: voucher_redemptions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_redemptions_id_seq', 1, false);


--
-- Name: vouchers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vouchers_id_seq', 1, false);


--
-- Name: water_intakes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.water_intakes_id_seq', 2, true);


--
-- Name: weight_changes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.weight_changes_id_seq', 2, true);


--
-- Name: workout_durations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.workout_durations_id_seq', 2, true);


--
-- Name: workout_preferences_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.workout_preferences_id_seq', 2, true);


--
-- Name: admin_activity_logs admin_activity_logs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin_activity_logs
    ADD CONSTRAINT admin_activity_logs_pkey PRIMARY KEY (id);


--
-- Name: banners banners_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.banners
    ADD CONSTRAINT banners_pkey PRIMARY KEY (id);


--
-- Name: best_shapes best_shapes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.best_shapes
    ADD CONSTRAINT best_shapes_pkey PRIMARY KEY (id);


--
-- Name: body_types body_types_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.body_types
    ADD CONSTRAINT body_types_pkey PRIMARY KEY (id);


--
-- Name: bothering_issues bothering_issues_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.bothering_issues
    ADD CONSTRAINT bothering_issues_pkey PRIMARY KEY (id);


--
-- Name: business_types business_types_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.business_types
    ADD CONSTRAINT business_types_pkey PRIMARY KEY (id);


--
-- Name: cache_locks cache_locks_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache_locks
    ADD CONSTRAINT cache_locks_pkey PRIMARY KEY (key);


--
-- Name: cache cache_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cache
    ADD CONSTRAINT cache_pkey PRIMARY KEY (key);


--
-- Name: categories categories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.categories
    ADD CONSTRAINT categories_pkey PRIMARY KEY (id);


--
-- Name: cms_pages cms_pages_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cms_pages
    ADD CONSTRAINT cms_pages_pkey PRIMARY KEY (id);


--
-- Name: cms_pages cms_pages_slug_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.cms_pages
    ADD CONSTRAINT cms_pages_slug_unique UNIQUE (slug);


--
-- Name: contact_us contact_us_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.contact_us
    ADD CONSTRAINT contact_us_pkey PRIMARY KEY (id);


--
-- Name: countries countries_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.countries
    ADD CONSTRAINT countries_pkey PRIMARY KEY (id);


--
-- Name: energy_levels energy_levels_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.energy_levels
    ADD CONSTRAINT energy_levels_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_pkey PRIMARY KEY (id);


--
-- Name: failed_jobs failed_jobs_uuid_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.failed_jobs
    ADD CONSTRAINT failed_jobs_uuid_unique UNIQUE (uuid);


--
-- Name: faqs faqs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.faqs
    ADD CONSTRAINT faqs_pkey PRIMARY KEY (id);


--
-- Name: food_hygiene_ratings food_hygiene_ratings_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.food_hygiene_ratings
    ADD CONSTRAINT food_hygiene_ratings_pkey PRIMARY KEY (id);


--
-- Name: food_hygiene_ratings food_hygiene_ratings_title_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.food_hygiene_ratings
    ADD CONSTRAINT food_hygiene_ratings_title_unique UNIQUE (title);


--
-- Name: home_section_vouchers home_section_vouchers_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.home_section_vouchers
    ADD CONSTRAINT home_section_vouchers_pkey PRIMARY KEY (id);


--
-- Name: home_sections home_sections_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.home_sections
    ADD CONSTRAINT home_sections_pkey PRIMARY KEY (id);


--
-- Name: job_batches job_batches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.job_batches
    ADD CONSTRAINT job_batches_pkey PRIMARY KEY (id);


--
-- Name: jobs jobs_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.jobs
    ADD CONSTRAINT jobs_pkey PRIMARY KEY (id);


--
-- Name: main_goals main_goals_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.main_goals
    ADD CONSTRAINT main_goals_pkey PRIMARY KEY (id);


--
-- Name: membership_plan_categories membership_plan_categories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.membership_plan_categories
    ADD CONSTRAINT membership_plan_categories_pkey PRIMARY KEY (id);


--
-- Name: membership_plans membership_plans_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.membership_plans
    ADD CONSTRAINT membership_plans_pkey PRIMARY KEY (id);


--
-- Name: membership_purchases membership_purchases_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.membership_purchases
    ADD CONSTRAINT membership_purchases_pkey PRIMARY KEY (id);


--
-- Name: migrations migrations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.migrations
    ADD CONSTRAINT migrations_pkey PRIMARY KEY (id);


--
-- Name: model_has_permissions model_has_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.model_has_permissions
    ADD CONSTRAINT model_has_permissions_pkey PRIMARY KEY (permission_id, model_id, model_type);


--
-- Name: model_has_roles model_has_roles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.model_has_roles
    ADD CONSTRAINT model_has_roles_pkey PRIMARY KEY (role_id, model_id, model_type);


--
-- Name: onboarding_options onboarding_options_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.onboarding_options
    ADD CONSTRAINT onboarding_options_pkey PRIMARY KEY (id);


--
-- Name: onboarding_questions onboarding_questions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.onboarding_questions
    ADD CONSTRAINT onboarding_questions_pkey PRIMARY KEY (id);


--
-- Name: password_reset_tokens password_reset_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.password_reset_tokens
    ADD CONSTRAINT password_reset_tokens_pkey PRIMARY KEY (email);


--
-- Name: permissions permissions_name_guard_name_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_name_guard_name_unique UNIQUE (name, guard_name);


--
-- Name: permissions permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.permissions
    ADD CONSTRAINT permissions_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_pkey PRIMARY KEY (id);


--
-- Name: personal_access_tokens personal_access_tokens_token_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.personal_access_tokens
    ADD CONSTRAINT personal_access_tokens_token_unique UNIQUE (token);


--
-- Name: public_notifications public_notifications_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.public_notifications
    ADD CONSTRAINT public_notifications_pkey PRIMARY KEY (id);


--
-- Name: role_has_permissions role_has_permissions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_pkey PRIMARY KEY (permission_id, role_id);


--
-- Name: roles roles_name_guard_name_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_name_guard_name_unique UNIQUE (name, guard_name);


--
-- Name: roles roles_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.roles
    ADD CONSTRAINT roles_pkey PRIMARY KEY (id);


--
-- Name: sessions sessions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sessions
    ADD CONSTRAINT sessions_pkey PRIMARY KEY (id);


--
-- Name: settings settings_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.settings
    ADD CONSTRAINT settings_pkey PRIMARY KEY (id);


--
-- Name: sleep_hours sleep_hours_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.sleep_hours
    ADD CONSTRAINT sleep_hours_pkey PRIMARY KEY (id);


--
-- Name: special_occasions special_occasions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.special_occasions
    ADD CONSTRAINT special_occasions_pkey PRIMARY KEY (id);


--
-- Name: tags tags_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tags
    ADD CONSTRAINT tags_pkey PRIMARY KEY (id);


--
-- Name: tags tags_slug_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tags
    ADD CONSTRAINT tags_slug_unique UNIQUE (slug);


--
-- Name: tai_chi_familiarities tai_chi_familiarities_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.tai_chi_familiarities
    ADD CONSTRAINT tai_chi_familiarities_pkey PRIMARY KEY (id);


--
-- Name: temp_membership_purchases temp_membership_purchases_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.temp_membership_purchases
    ADD CONSTRAINT temp_membership_purchases_pkey PRIMARY KEY (id);


--
-- Name: temp_users temp_users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.temp_users
    ADD CONSTRAINT temp_users_pkey PRIMARY KEY (id);


--
-- Name: temp_users temp_users_username_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.temp_users
    ADD CONSTRAINT temp_users_username_unique UNIQUE (username);


--
-- Name: training_frequencies training_frequencies_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.training_frequencies
    ADD CONSTRAINT training_frequencies_pkey PRIMARY KEY (id);


--
-- Name: user_notification_preferences user_notification_preferences_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_notification_preferences
    ADD CONSTRAINT user_notification_preferences_pkey PRIMARY KEY (id);


--
-- Name: user_onboarding_answers user_onboarding_answers_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboarding_answers
    ADD CONSTRAINT user_onboarding_answers_pkey PRIMARY KEY (id);


--
-- Name: user_onboardings user_onboardings_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboardings
    ADD CONSTRAINT user_onboardings_pkey PRIMARY KEY (id);


--
-- Name: users users_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_pkey PRIMARY KEY (id);


--
-- Name: users users_username_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_username_unique UNIQUE (username);


--
-- Name: vendor_branches vendor_branches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_branches
    ADD CONSTRAINT vendor_branches_pkey PRIMARY KEY (id);


--
-- Name: vendor_categories vendor_categories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_categories
    ADD CONSTRAINT vendor_categories_pkey PRIMARY KEY (id);


--
-- Name: vendor_details vendor_details_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_details
    ADD CONSTRAINT vendor_details_pkey PRIMARY KEY (id);


--
-- Name: vendor_documents vendor_documents_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_documents
    ADD CONSTRAINT vendor_documents_pkey PRIMARY KEY (id);


--
-- Name: vendor_opening_hours vendor_opening_hours_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_opening_hours
    ADD CONSTRAINT vendor_opening_hours_pkey PRIMARY KEY (id);


--
-- Name: voucher_branches voucher_branches_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_branches
    ADD CONSTRAINT voucher_branches_pkey PRIMARY KEY (id);


--
-- Name: voucher_categories voucher_categories_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_categories
    ADD CONSTRAINT voucher_categories_pkey PRIMARY KEY (id);


--
-- Name: voucher_categories voucher_categories_voucher_id_category_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_categories
    ADD CONSTRAINT voucher_categories_voucher_id_category_id_unique UNIQUE (voucher_id, category_id);


--
-- Name: voucher_favorites voucher_favorites_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_favorites
    ADD CONSTRAINT voucher_favorites_pkey PRIMARY KEY (id);


--
-- Name: voucher_favorites voucher_favorites_user_id_voucher_id_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_favorites
    ADD CONSTRAINT voucher_favorites_user_id_voucher_id_unique UNIQUE (user_id, voucher_id);


--
-- Name: voucher_redemption_codes voucher_redemption_codes_code_unique; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemption_codes
    ADD CONSTRAINT voucher_redemption_codes_code_unique UNIQUE (code);


--
-- Name: voucher_redemption_codes voucher_redemption_codes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemption_codes
    ADD CONSTRAINT voucher_redemption_codes_pkey PRIMARY KEY (id);


--
-- Name: voucher_redemptions voucher_redemptions_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemptions
    ADD CONSTRAINT voucher_redemptions_pkey PRIMARY KEY (id);


--
-- Name: vouchers vouchers_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vouchers
    ADD CONSTRAINT vouchers_pkey PRIMARY KEY (id);


--
-- Name: water_intakes water_intakes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.water_intakes
    ADD CONSTRAINT water_intakes_pkey PRIMARY KEY (id);


--
-- Name: weight_changes weight_changes_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.weight_changes
    ADD CONSTRAINT weight_changes_pkey PRIMARY KEY (id);


--
-- Name: workout_durations workout_durations_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.workout_durations
    ADD CONSTRAINT workout_durations_pkey PRIMARY KEY (id);


--
-- Name: workout_preferences workout_preferences_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.workout_preferences
    ADD CONSTRAINT workout_preferences_pkey PRIMARY KEY (id);


--
-- Name: cms_pages_slug_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cms_pages_slug_index ON public.cms_pages USING btree (slug);


--
-- Name: cms_pages_status_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX cms_pages_status_index ON public.cms_pages USING btree (status);


--
-- Name: jobs_queue_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX jobs_queue_index ON public.jobs USING btree (queue);


--
-- Name: model_has_permissions_model_id_model_type_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX model_has_permissions_model_id_model_type_index ON public.model_has_permissions USING btree (model_id, model_type);


--
-- Name: model_has_roles_model_id_model_type_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX model_has_roles_model_id_model_type_index ON public.model_has_roles USING btree (model_id, model_type);


--
-- Name: personal_access_tokens_tokenable_type_tokenable_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX personal_access_tokens_tokenable_type_tokenable_id_index ON public.personal_access_tokens USING btree (tokenable_type, tokenable_id);


--
-- Name: sessions_last_activity_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_last_activity_index ON public.sessions USING btree (last_activity);


--
-- Name: sessions_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX sessions_user_id_index ON public.sessions USING btree (user_id);


--
-- Name: taggables_taggable_id_taggable_type_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX taggables_taggable_id_taggable_type_index ON public.taggables USING btree (taggable_id, taggable_type);


--
-- Name: voucher_categories_category_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX voucher_categories_category_id_index ON public.voucher_categories USING btree (category_id);


--
-- Name: voucher_categories_voucher_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX voucher_categories_voucher_id_index ON public.voucher_categories USING btree (voucher_id);


--
-- Name: vouchers_expiry_date_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX vouchers_expiry_date_index ON public.vouchers USING btree (expiry_date);


--
-- Name: vouchers_status_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX vouchers_status_index ON public.vouchers USING btree (status);


--
-- Name: vouchers_user_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX vouchers_user_id_index ON public.vouchers USING btree (user_id);


--
-- Name: vouchers_vendor_detail_id_index; Type: INDEX; Schema: public; Owner: postgres
--

CREATE INDEX vouchers_vendor_detail_id_index ON public.vouchers USING btree (vendor_detail_id);


--
-- Name: banners banners_vendor_detail_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.banners
    ADD CONSTRAINT banners_vendor_detail_id_foreign FOREIGN KEY (vendor_detail_id) REFERENCES public.vendor_details(id) ON DELETE CASCADE;


--
-- Name: banners banners_voucher_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.banners
    ADD CONSTRAINT banners_voucher_id_foreign FOREIGN KEY (voucher_id) REFERENCES public.vouchers(id) ON DELETE CASCADE;


--
-- Name: home_section_vouchers home_section_vouchers_home_section_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.home_section_vouchers
    ADD CONSTRAINT home_section_vouchers_home_section_id_foreign FOREIGN KEY (home_section_id) REFERENCES public.home_sections(id) ON DELETE CASCADE;


--
-- Name: home_section_vouchers home_section_vouchers_voucher_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.home_section_vouchers
    ADD CONSTRAINT home_section_vouchers_voucher_id_foreign FOREIGN KEY (voucher_id) REFERENCES public.vouchers(id) ON DELETE CASCADE;


--
-- Name: home_sections home_sections_category_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.home_sections
    ADD CONSTRAINT home_sections_category_id_foreign FOREIGN KEY (category_id) REFERENCES public.categories(id) ON DELETE CASCADE;


--
-- Name: model_has_permissions model_has_permissions_permission_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.model_has_permissions
    ADD CONSTRAINT model_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES public.permissions(id) ON DELETE CASCADE;


--
-- Name: model_has_roles model_has_roles_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.model_has_roles
    ADD CONSTRAINT model_has_roles_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- Name: onboarding_options onboarding_options_question_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.onboarding_options
    ADD CONSTRAINT onboarding_options_question_id_foreign FOREIGN KEY (question_id) REFERENCES public.onboarding_questions(id) ON DELETE CASCADE;


--
-- Name: role_has_permissions role_has_permissions_permission_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_permission_id_foreign FOREIGN KEY (permission_id) REFERENCES public.permissions(id) ON DELETE CASCADE;


--
-- Name: role_has_permissions role_has_permissions_role_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.role_has_permissions
    ADD CONSTRAINT role_has_permissions_role_id_foreign FOREIGN KEY (role_id) REFERENCES public.roles(id) ON DELETE CASCADE;


--
-- Name: taggables taggables_tag_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.taggables
    ADD CONSTRAINT taggables_tag_id_foreign FOREIGN KEY (tag_id) REFERENCES public.tags(id) ON DELETE CASCADE;


--
-- Name: user_notification_preferences user_notification_preferences_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_notification_preferences
    ADD CONSTRAINT user_notification_preferences_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_onboarding_answers user_onboarding_answers_option_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboarding_answers
    ADD CONSTRAINT user_onboarding_answers_option_id_foreign FOREIGN KEY (option_id) REFERENCES public.onboarding_options(id) ON DELETE CASCADE;


--
-- Name: user_onboarding_answers user_onboarding_answers_question_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboarding_answers
    ADD CONSTRAINT user_onboarding_answers_question_id_foreign FOREIGN KEY (question_id) REFERENCES public.onboarding_questions(id) ON DELETE CASCADE;


--
-- Name: user_onboarding_answers user_onboarding_answers_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboarding_answers
    ADD CONSTRAINT user_onboarding_answers_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: user_onboardings user_onboardings_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_onboardings
    ADD CONSTRAINT user_onboardings_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: users users_vendor_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.users
    ADD CONSTRAINT users_vendor_user_id_foreign FOREIGN KEY (vendor_user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: vendor_branches vendor_branches_vendor_detail_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.vendor_branches
    ADD CONSTRAINT vendor_branches_vendor_detail_id_foreign FOREIGN KEY (vendor_detail_id) REFERENCES public.vendor_details(id) ON DELETE CASCADE;


--
-- Name: voucher_branches voucher_branches_vendor_branch_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_branches
    ADD CONSTRAINT voucher_branches_vendor_branch_id_foreign FOREIGN KEY (vendor_branch_id) REFERENCES public.vendor_branches(id) ON DELETE CASCADE;


--
-- Name: voucher_branches voucher_branches_voucher_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_branches
    ADD CONSTRAINT voucher_branches_voucher_id_foreign FOREIGN KEY (voucher_id) REFERENCES public.vouchers(id) ON DELETE CASCADE;


--
-- Name: voucher_favorites voucher_favorites_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_favorites
    ADD CONSTRAINT voucher_favorites_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: voucher_favorites voucher_favorites_voucher_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_favorites
    ADD CONSTRAINT voucher_favorites_voucher_id_foreign FOREIGN KEY (voucher_id) REFERENCES public.vouchers(id) ON DELETE CASCADE;


--
-- Name: voucher_redemption_codes voucher_redemption_codes_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemption_codes
    ADD CONSTRAINT voucher_redemption_codes_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: voucher_redemption_codes voucher_redemption_codes_voucher_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemption_codes
    ADD CONSTRAINT voucher_redemption_codes_voucher_id_foreign FOREIGN KEY (voucher_id) REFERENCES public.vouchers(id) ON DELETE CASCADE;


--
-- Name: voucher_redemptions voucher_redemptions_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemptions
    ADD CONSTRAINT voucher_redemptions_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


--
-- Name: voucher_redemptions voucher_redemptions_vendor_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemptions
    ADD CONSTRAINT voucher_redemptions_vendor_user_id_foreign FOREIGN KEY (vendor_user_id) REFERENCES public.users(id) ON DELETE SET NULL;


--
-- Name: voucher_redemptions voucher_redemptions_voucher_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.voucher_redemptions
    ADD CONSTRAINT voucher_redemptions_voucher_id_foreign FOREIGN KEY (voucher_id) REFERENCES public.vouchers(id) ON DELETE CASCADE;


--
-- PostgreSQL database dump complete
--

\unrestrict 8ungj90eOzNpQMmZcuqT119V8SwfyxXegDVMNxbHoKLSpUOh0A32LWMeUt5kWct

