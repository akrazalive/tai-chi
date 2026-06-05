--
-- PostgreSQL database dump
--

\restrict LoLUxXG9kHgGuebHSaTJL3mkdzcaHQFs2HRvFgNgQugZ3zk1Wh01xrh0szN4JY5

-- Dumped from database version 15.17
-- Dumped by pg_dump version 15.17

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

--
-- Name: public; Type: SCHEMA; Schema: -; Owner: postgres
--

-- *not* creating schema, since initdb creates it


ALTER SCHEMA public OWNER TO postgres;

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
    CONSTRAINT banners_link_type_check CHECK (((link_type)::text = ANY (ARRAY[('voucher'::character varying)::text, ('vendor'::character varying)::text, ('external'::character varying)::text])))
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
    CONSTRAINT home_sections_type_check CHECK (((type)::text = ANY (ARRAY[('trending'::character varying)::text, ('featured'::character varying)::text, ('category'::character varying)::text])))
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
    updated_at timestamp(0) without time zone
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
    updated_at timestamp(0) without time zone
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
    voucher_expiry_reminder integer DEFAULT 1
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
-- Name: admin_activity_logs id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.admin_activity_logs ALTER COLUMN id SET DEFAULT nextval('public.admin_activity_logs_id_seq'::regclass);


--
-- Name: banners id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.banners ALTER COLUMN id SET DEFAULT nextval('public.banners_id_seq'::regclass);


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
-- Name: temp_membership_purchases id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.temp_membership_purchases ALTER COLUMN id SET DEFAULT nextval('public.temp_membership_purchases_id_seq'::regclass);


--
-- Name: temp_users id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.temp_users ALTER COLUMN id SET DEFAULT nextval('public.temp_users_id_seq'::regclass);


--
-- Name: user_notification_preferences id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_notification_preferences ALTER COLUMN id SET DEFAULT nextval('public.user_notification_preferences_id_seq'::regclass);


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
-- Data for Name: admin_activity_logs; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.admin_activity_logs (id, user_id, action, ip_address, user_agent, created_at, updated_at) FROM stdin;
1	1	Login	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-01-31 05:55:30	2026-01-31 05:55:30
2	1	Logout	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-01-31 07:24:24	2026-01-31 07:24:24
3	1	Login	127.0.0.1	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-01-31 07:24:36	2026-01-31 07:24:36
4	1	Login	117.213.29.104	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-01-31 10:43:06	2026-01-31 10:43:06
5	1	Logout	117.213.29.104	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-01-31 11:00:44	2026-01-31 11:00:44
6	1	Login	117.244.205.181	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-01-31 14:49:24	2026-01-31 14:49:24
7	1	Login	49.37.224.26	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-01-31 14:53:02	2026-01-31 14:53:02
8	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-01 05:03:53	2026-02-01 05:03:53
9	1	Logout	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-01 07:14:13	2026-02-01 07:14:13
10	1	Login	86.98.15.106	Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:147.0) Gecko/20100101 Firefox/147.0	2026-02-02 06:45:07	2026-02-02 06:45:07
11	1	Logout	86.98.15.106	Mozilla/5.0 (Macintosh; Intel Mac OS X 10.15; rv:147.0) Gecko/20100101 Firefox/147.0	2026-02-02 06:46:41	2026-02-02 06:46:41
12	1	Login	152.58.217.61	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-02 07:38:53	2026-02-02 07:38:53
13	1	Login	117.254.5.93	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-02 08:30:39	2026-02-02 08:30:39
14	1	Login	152.58.217.61	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-02 10:09:12	2026-02-02 10:09:12
15	1	Login	59.98.221.115	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-02 15:27:21	2026-02-02 15:27:21
16	1	Login	59.98.221.115	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-03 04:38:01	2026-02-03 04:38:01
17	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-03 07:52:38	2026-02-03 07:52:38
18	1	Login	59.98.221.115	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-03 08:29:09	2026-02-03 08:29:09
19	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-03 11:51:05	2026-02-03 11:51:05
20	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-03 15:03:41	2026-02-03 15:03:41
21	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-04 02:52:18	2026-02-04 02:52:18
22	1	Login	117.244.205.53	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-04 04:57:30	2026-02-04 04:57:30
23	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-04 07:07:08	2026-02-04 07:07:08
24	1	Login	117.244.205.53	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-04 07:47:30	2026-02-04 07:47:30
25	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-04 09:07:42	2026-02-04 09:07:42
26	1	Login	59.88.101.34	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-05 04:33:28	2026-02-05 04:33:28
27	1	Login	59.88.101.34	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-05 07:11:29	2026-02-05 07:11:29
28	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-05 09:09:44	2026-02-05 09:09:44
29	1	Login	117.244.204.101	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-06 02:48:57	2026-02-06 02:48:57
30	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-06 05:12:03	2026-02-06 05:12:03
31	1	Login	117.244.204.101	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-06 11:10:34	2026-02-06 11:10:34
32	1	Login	49.37.224.20	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-06 11:28:56	2026-02-06 11:28:56
33	1	Login	49.37.226.56	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-07 03:13:45	2026-02-07 03:13:45
34	1	Login	59.182.224.25	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-07 03:31:34	2026-02-07 03:31:34
35	1	Login	59.182.224.25	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-07 10:02:40	2026-02-07 10:02:40
36	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-08 07:08:06	2026-02-08 07:08:06
37	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-08 14:01:24	2026-02-08 14:01:24
38	1	Login	59.88.126.88	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-09 03:48:59	2026-02-09 03:48:59
39	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-09 05:39:33	2026-02-09 05:39:33
40	1	Login	59.88.126.88	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-09 11:12:52	2026-02-09 11:12:52
41	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-09 12:09:56	2026-02-09 12:09:56
42	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-09 15:16:34	2026-02-09 15:16:34
43	1	Login	59.182.234.40	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-10 03:34:51	2026-02-10 03:34:51
44	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-10 11:26:13	2026-02-10 11:26:13
45	1	Login	59.182.234.40	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-10 11:40:39	2026-02-10 11:40:39
46	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-11 11:46:27	2026-02-11 11:46:27
47	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-11 16:27:59	2026-02-11 16:27:59
48	1	Login	117.244.201.213	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-12 04:05:04	2026-02-12 04:05:04
49	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-12 05:24:40	2026-02-12 05:24:40
50	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-12 09:48:14	2026-02-12 09:48:14
51	1	Login	157.51.204.227	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-12 10:04:26	2026-02-12 10:04:26
52	1	Login	117.244.201.213	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-12 12:14:43	2026-02-12 12:14:43
53	1	Login	59.88.120.116	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-12 15:25:04	2026-02-12 15:25:04
54	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-12 16:12:17	2026-02-12 16:12:17
55	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 04:12:55	2026-02-13 04:12:55
56	1	Logout	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 04:29:46	2026-02-13 04:29:46
57	1	Login	152.59.222.170	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 06:13:37	2026-02-13 06:13:37
58	1	Login	152.59.222.170	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 10:33:02	2026-02-13 10:33:02
59	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 10:33:09	2026-02-13 10:33:09
60	1	Logout	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 10:33:20	2026-02-13 10:33:20
61	1	Login	59.88.120.116	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 10:49:46	2026-02-13 10:49:46
62	1	Login	59.98.220.104	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 14:06:46	2026-02-13 14:06:46
63	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 15:12:45	2026-02-13 15:12:45
64	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-13 17:42:30	2026-02-13 17:42:30
65	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-14 02:34:23	2026-02-14 02:34:23
66	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-14 06:49:09	2026-02-14 06:49:09
67	1	Login	59.98.220.104	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-14 07:45:14	2026-02-14 07:45:14
68	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-14 10:59:22	2026-02-14 10:59:22
69	1	Login	117.244.194.145	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-14 17:10:39	2026-02-14 17:10:39
70	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-15 11:44:13	2026-02-15 11:44:13
71	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-15 15:04:51	2026-02-15 15:04:51
72	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-15 22:39:38	2026-02-15 22:39:38
73	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 02:36:44	2026-02-16 02:36:44
74	1	Logout	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 02:36:51	2026-02-16 02:36:51
75	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 02:37:10	2026-02-16 02:37:10
76	1	Logout	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 03:36:15	2026-02-16 03:36:15
77	1	Login	117.254.10.97	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 03:36:35	2026-02-16 03:36:35
78	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 04:24:36	2026-02-16 04:24:36
79	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 07:03:04	2026-02-16 07:03:04
80	1	Login	117.254.10.97	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 09:09:43	2026-02-16 09:09:43
81	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 13:36:43	2026-02-16 13:36:43
82	1	Logout	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 18:41:21	2026-02-16 18:41:21
83	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-16 18:58:42	2026-02-16 18:58:42
84	1	Login	154.192.86.30	Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-02-21 17:00:22	2026-02-21 17:00:22
85	1	Login	49.37.226.214	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36	2026-02-21 17:26:24	2026-02-21 17:26:24
86	1	Login	49.37.224.113	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36	2026-02-22 13:17:57	2026-02-22 13:17:57
87	1	Login	117.244.195.6	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36	2026-03-03 16:27:31	2026-03-03 16:27:31
88	1	Login	49.37.225.125	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-03-26 15:58:10	2026-03-26 15:58:10
89	1	Logout	49.37.225.125	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-03-26 15:58:39	2026-03-26 15:58:39
90	1	Login	49.37.225.125	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-03-26 15:58:55	2026-03-26 15:58:55
91	1	Login	84.65.134.16	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-03-30 18:57:53	2026-03-30 18:57:53
92	1	Login	84.65.134.16	Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) SamsungBrowser/29.0 Chrome/136.0.0.0 Mobile Safari/537.36	2026-04-05 07:44:30	2026-04-05 07:44:30
93	1	Login	84.65.134.16	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36	2026-04-05 08:18:36	2026-04-05 08:18:36
94	1	Login	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-04-17 09:13:41	2026-04-17 09:13:41
95	1	Login	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-04-19 16:47:13	2026-04-19 16:47:13
96	1	Login	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-04-19 17:09:29	2026-04-19 17:09:29
97	1	Logout	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-04-19 17:19:30	2026-04-19 17:19:30
98	1	Login	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-04-19 17:21:13	2026-04-19 17:21:13
99	1	Login	49.37.225.102	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-25 13:07:49	2026-04-25 13:07:49
100	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-26 10:54:49	2026-04-26 10:54:49
101	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-26 15:07:20	2026-04-26 15:07:20
102	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-27 04:42:41	2026-04-27 04:42:41
103	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:149.0) Gecko/20100101 Firefox/149.0	2026-04-27 05:11:34	2026-04-27 05:11:34
104	1	Login	223.123.0.215	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-04-27 09:07:59	2026-04-27 09:07:59
105	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-27 19:43:38	2026-04-27 19:43:38
106	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-04-28 08:01:35	2026-04-28 08:01:35
107	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-28 09:56:10	2026-04-28 09:56:10
108	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-29 05:03:43	2026-04-29 05:03:43
109	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-04-29 07:11:57	2026-04-29 07:11:57
110	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-29 12:06:53	2026-04-29 12:06:53
111	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-29 12:09:59	2026-04-29 12:09:59
112	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-04-30 09:45:43	2026-04-30 09:45:43
113	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-30 10:36:23	2026-04-30 10:36:23
114	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-04-30 18:29:10	2026-04-30 18:29:10
115	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-04-30 18:41:47	2026-04-30 18:41:47
116	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-01 03:34:15	2026-05-01 03:34:15
117	1	Logout	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-01 03:34:24	2026-05-01 03:34:24
118	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-01 03:34:49	2026-05-01 03:34:49
119	1	Login	103.103.123.114	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-01 05:02:58	2026-05-01 05:02:58
120	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-01 09:35:55	2026-05-01 09:35:55
121	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-01 09:57:21	2026-05-01 09:57:21
122	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-01 17:49:25	2026-05-01 17:49:25
123	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-01 19:19:54	2026-05-01 19:19:54
124	80	Vendor Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-01 19:21:03	2026-05-01 19:21:03
125	4	Vendor Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-01 20:17:43	2026-05-01 20:17:43
126	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 02:24:47	2026-05-02 02:24:47
127	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 02:36:01	2026-05-02 02:36:01
128	1	Logout	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 04:12:20	2026-05-02 04:12:20
129	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 04:16:27	2026-05-02 04:16:27
130	4	Vendor Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-02 04:16:49	2026-05-02 04:16:49
131	1	Login	152.58.200.244	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 04:19:25	2026-05-02 04:19:25
132	1	Logout	152.58.200.244	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 05:24:31	2026-05-02 05:24:31
133	4	Vendor Login	152.58.200.244	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 05:43:46	2026-05-02 05:43:46
134	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-02 06:10:44	2026-05-02 06:10:44
135	1	Login	154.57.219.94	Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.4 Safari/605.1.15	2026-05-02 07:13:28	2026-05-02 07:13:28
136	1	Login	66.102.122.156	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 08:45:18	2026-05-02 08:45:18
137	1	Login	117.244.194.77	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 11:46:36	2026-05-02 11:46:36
138	1	Login	66.102.122.156	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 14:23:39	2026-05-02 14:23:39
139	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-02 16:52:35	2026-05-02 16:52:35
140	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-02 17:34:41	2026-05-02 17:34:41
141	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 05:42:58	2026-05-03 05:42:58
142	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-03 05:53:34	2026-05-03 05:53:34
143	1	Login	66.102.122.156	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-03 07:40:15	2026-05-03 07:40:15
144	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 09:20:04	2026-05-03 09:20:04
145	80	Vendor Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 11:34:38	2026-05-03 11:34:38
146	80	Logout	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 11:47:39	2026-05-03 11:47:39
147	4	Vendor Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 11:47:55	2026-05-03 11:47:55
148	1	Login	66.102.122.156	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-03 11:47:55	2026-05-03 11:47:55
149	4	Logout	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 11:55:38	2026-05-03 11:55:38
150	4	Vendor Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-03 12:04:06	2026-05-03 12:04:06
151	4	Vendor Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 12:23:03	2026-05-03 12:23:03
152	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-03 20:28:42	2026-05-03 20:28:42
153	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 02:13:07	2026-05-04 02:13:07
154	1	Login	59.94.156.113	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 02:13:10	2026-05-04 02:13:10
155	88	Vendor Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-04 03:57:54	2026-05-04 03:57:54
156	1	Login	66.102.122.206	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 06:24:10	2026-05-04 06:24:10
157	1	Login	206.135.171.121	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-04 06:36:44	2026-05-04 06:36:44
158	1	Login	152.58.216.92	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 09:03:50	2026-05-04 09:03:50
159	1	Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 09:40:20	2026-05-04 09:40:20
160	4	Vendor Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-04 09:50:58	2026-05-04 09:50:58
161	4	Logout	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-04 09:52:46	2026-05-04 09:52:46
162	4	Vendor Login	49.37.226.36	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-04 10:04:45	2026-05-04 10:04:45
163	4	Vendor Login	152.58.216.92	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 10:04:58	2026-05-04 10:04:58
164	4	Logout	152.58.216.92	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 10:11:12	2026-05-04 10:11:12
165	1	Login	152.58.216.92	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 10:11:16	2026-05-04 10:11:16
166	1	Logout	152.58.216.92	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 10:14:41	2026-05-04 10:14:41
167	4	Vendor Login	152.58.216.92	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-04 10:14:51	2026-05-04 10:14:51
168	1	Login	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-05-04 17:45:35	2026-05-04 17:45:35
169	1	Login	90.250.50.108	Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Mobile Safari/537.36	2026-05-04 17:55:56	2026-05-04 17:55:56
170	1	Login	217.43.36.245	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-05-06 12:48:17	2026-05-06 12:48:17
171	4	Vendor Login	217.43.36.245	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-05-06 13:27:47	2026-05-06 13:27:47
172	1	Login	49.37.224.99	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-06 14:47:57	2026-05-06 14:47:57
173	4	Vendor Login	49.37.224.99	Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:150.0) Gecko/20100101 Firefox/150.0	2026-05-06 14:49:00	2026-05-06 14:49:00
174	1	Login	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-05-06 15:30:34	2026-05-06 15:30:34
175	1	Login	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	2026-05-06 20:35:43	2026-05-06 20:35:43
176	1	Login	157.51.241.213	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-07 04:24:01	2026-05-07 04:24:01
177	1	Login	66.102.122.184	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	2026-05-08 10:22:35	2026-05-08 10:22:35
\.


--
-- Data for Name: banners; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.banners (id, title, subtitle, tagline, image, link_type, voucher_id, vendor_detail_id, external_url, status, sort_order, created_at, updated_at, deleted_at) FROM stdin;
2	Sunday Roast Special	Premium Sunday roast with all the trimmings	Halal Kitchen	177763653669f494b838224.jpg	voucher	6	\N	\N	t	0	2026-02-05 09:34:16	2026-05-01 11:55:36	\N
1	Saturday Roast Special	Premium staurday roast with all the trimmings	Halal Kitchen	177764058869f4a48ce264d.jpg	vendor	\N	3	\N	t	0	2026-02-05 07:11:59	2026-05-01 13:03:09	\N
\.


--
-- Data for Name: business_types; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.business_types (id, title, status, created_by, updated_by, deleted_at, created_at, updated_at) FROM stdin;
3	Sole Proprietorship	1	1	1	\N	2026-01-31 10:44:08	2026-02-01 06:32:14
2	Partnership	1	1	1	\N	2026-01-31 10:09:42	2026-02-01 06:32:30
1	Limited Liability Company (LLC)	1	1	1	\N	2026-01-31 07:30:59	2026-02-01 06:32:49
4	Corporation	1	1	\N	\N	2026-02-01 06:33:01	2026-02-01 06:33:01
\.


--
-- Data for Name: cache; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cache (key, value, expiration) FROM stdin;
indulge_cache_spatie.permission.cache	a:3:{s:5:"alias";a:0:{}s:11:"permissions";a:0:{}s:5:"roles";a:0:{}}	1777975856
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
6	Halal	<p>dasd</p>	0	1	1	\N	2026-01-31 07:10:29	2026-04-30 19:23:55	177019631469830d5ae64e5.jpg	1770354966698579169fbe3.png
4	Casual Dining	<p>dsadasd asda sd ss</p>	1	1	1	\N	2026-01-31 06:48:14	2026-05-01 10:17:34	177763065469f47dbeb41a2.jpg	177763065469f47dbed48ce.png
5	Fine Dining	<p>asdasd</p>	1	1	1	\N	2026-01-31 07:10:16	2026-05-01 10:44:04	177763224469f483f4580b9.jpg	177763224469f483f4786a2.png
7	Vehicle Care	<p>Vehicle Care</p>	1	1	1	\N	2026-01-31 10:43:23	2026-05-01 10:46:43	177763240369f484932553a.jpg	177763240369f48493463d4.png
8	Retail & Fashion	<p>Retail &amp; Fashion</p>	1	1	1	\N	2026-02-01 05:13:26	2026-05-01 10:49:03	177763254369f4851f5c00c.jpg	177763254369f4851f7cb0d.png
9	Travel	<p>Travel</p>	1	1	1	\N	2026-02-01 05:13:38	2026-05-01 11:45:46	177763594569f49269f0d97.jpg	177763594669f4926a1c41b.png
12	Child Friendly	<p>Child Friendly</p>	1	1	\N	\N	2026-05-02 02:46:32	2026-05-02 02:46:32	177768999269f56588186d7.jpg	177768999269f5658838367.png
13	Experience & Entertainment	<p>Experience &amp; Entertainment</p>	1	1	\N	\N	2026-05-02 02:48:15	2026-05-02 02:48:15	177769009569f565ef955d0.jpg	177769009569f565efb4ed8.png
14	Gym	<p>Gym</p>	1	1	\N	\N	2026-05-02 02:50:18	2026-05-02 02:50:18	177769021769f56669d1c5f.jpg	177769021869f5666a0002e.png
11	Hotel & Spa	<p>Hotel/Spa</p>	1	1	1	\N	2026-02-01 05:14:02	2026-05-02 02:50:53	177763283169f4863fabd08.jpg	177763283169f4863fcdb63.png
10	Hair & Beauty	<p>Hair/Beauty</p>	1	1	1	\N	2026-02-01 05:13:50	2026-05-02 02:51:10	177763293469f486a68baf6.jpg	177763293469f486a6ac5d2.png
\.


--
-- Data for Name: cms_pages; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.cms_pages (id, title, slug, description, status, created_by, created_at, updated_at, deleted_at) FROM stdin;
8	Vendor Usage Policy	vendor-usage-policy	<p>The use of all IndulgePass products are for the sole use of IndulgePass members who have a&nbsp;</p><p>valid Membership obtained via the IndulgePass mobile application ( App). All users are subject&nbsp;</p><p>to the Usage Policy and any terms of use included on the Offers. Users should read the policy&nbsp;</p><p>carefully prior to use.&nbsp;</p><p><br></p><p>This policy outlines the terms and guidelines for using our app, services, and offers. By using&nbsp;</p><p>IndulgePass, you agree to the following terms:&nbsp;</p><p><br></p><p><strong>1. Products&nbsp;</strong></p><p>IndulgePass provides access to a variety of exclusive offers and discounts across multiple&nbsp;</p><p>categories including dining, travel, wellness, retail, and more. Offers are curated and updated&nbsp;</p><p>regularly to ensure members receive premium value.&nbsp;</p><p><br></p><p><strong>2. Primary Membership&nbsp;</strong></p><p>Each IndulgePass account is tied to a Primary Member—the individual who registers and&nbsp;</p><p>manages the membership. All usage, benefits, and communications will be associated with this&nbsp;</p><p>account.&nbsp;</p><p><br></p><p><strong>3. Refunds&nbsp;</strong></p><p>Refunds are only available within a specified refund window (see "Product Back Guarantee"&nbsp;</p><p>section). Outside of that period, all sales are considered final unless required by local&nbsp;</p><p>consumer law.&nbsp;</p><p><br></p><p><strong>4. Redeeming Offers&nbsp;</strong></p><p>To redeem an offer:&nbsp;</p><p>• Log into your IndulgePass app.&nbsp;</p><p>• Select the participating merchant.&nbsp;</p><p>• Follow the specific redemption instructions (e.g., scanning a QR code, showing a digital&nbsp;</p><p>pass, etc.).&nbsp;</p><p>Offers must be redeemed before payment is made and cannot be applied retroactively.&nbsp;</p><p><br></p><p><strong>5. Offer Validity&nbsp;</strong></p><p>Each offer includes specific validity dates and terms of use. Some are single-use; others may be&nbsp;</p><p>reusable. Expired offers cannot be redeemed or reissued.&nbsp;</p><p><br></p><p><strong>6. Exclusion Days&nbsp;</strong></p><p>Some offers may not be valid on:&nbsp;</p><p>• Public holidays&nbsp;</p><p>• Special occasions (e.g., Valentine's Day, New Year's Eve)&nbsp;</p><p>• Weekends (where noted)&nbsp;</p><p>Exclusion days vary by merchant. Always check the offer details before planning your visit.&nbsp;</p><p><br></p><p><strong>7. Validity by Category&nbsp;</strong></p><p>Different categories may have varying terms:&nbsp;</p><p>• Casual Dining: Offers may be used daily unless stated otherwise. Group size limits may&nbsp;</p><p>apply.&nbsp;</p><p>• Fine Dining: Advance booking is recommended. Dress codes may apply.&nbsp;</p><p>• Halal: Verified Halal merchants are labelled; please confirm with the venue.&nbsp;</p><p>• Vehicle Care: Offers may require appointments and are limited to specific services.&nbsp;</p><p>• Retail &amp; Fashion: Offers may exclude sale items or specific brands.&nbsp;</p><p>• Travel: Offers apply to select destinations and providers only. Subject to availability.&nbsp;</p><p>• Child-Friendly: Offers suitable for families; check age restrictions where applicable.&nbsp;</p><p>• Hair &amp; Beauty: Appointment may be required. Some treatments may be excluded.&nbsp;</p><p>• Experiences &amp; Entertainment: Subject to availability. Advance booking may be&nbsp;</p><p>required.&nbsp;</p><p>• Hotels &amp; Spa: Offers may require minimum stay or weekday use.&nbsp;</p><p>• Gym: Offers may be for trial sessions or limited-time access only.&nbsp;</p><p><br></p><p><strong>8. Users per Membership&nbsp;</strong></p><p>Each membership is intended for individual use. Sharing login credentials is prohibited. Some&nbsp;</p><p>tiers may allow limited sharing with family members; please refer to your membership plan&nbsp;</p><p>details.&nbsp;</p><p><br></p><p><strong>9. Free Trial Period&nbsp;</strong></p><p>A free trial may be available to new users. During this time, you can access selected offers with&nbsp;</p><p>no charge. Limit one trial per user/device.&nbsp;</p><p><br></p><p><strong>10. Product Back Guarantee&nbsp;</strong></p><p>We offer a 7-day money-back guarantee from the date of purchase, provided no offers have&nbsp;</p><p>been redeemed. To request a refund, contact our support team via the app or website.&nbsp;</p><p><br></p><p><strong>11. Reservations&nbsp;</strong></p><p>For certain merchants (especially fine dining, spas, hotels), reservations are required. Failure to&nbsp;</p><p>make or honour a reservation may result in forfeiture of the offer.&nbsp;</p><p><br></p><p><strong>12. General&nbsp;</strong></p><p>• Offers are subject to change or withdrawal at any time without notice.&nbsp;</p><p>• Misuse or abuse of offers may result in membership suspension or cancellation.&nbsp;</p><p>• IndulgePass is not responsible for service quality or availability at partner venues.&nbsp;</p><p><br></p><p><strong>13. Intellectual Property&nbsp;</strong></p><p>All content within the IndulgePass app—including logos, text, design, and offers—is the&nbsp;</p><p>intellectual property of IndulgePass and may not be copied, reproduced, or distributed without&nbsp;</p><p>written permission.&nbsp;</p><p>If you have any questions, please reach out to our support team via the Help section in the app.</p><p>&nbsp;</p><p><strong>14. Contact Us&nbsp;</strong></p><p>For any questions or concerns, please contact:&nbsp;</p><p>Email: <a href="https://project2.dxtserver.com/public/admin/cms_pages/edit/support@indulgepass.co.uk&nbsp;" rel="noopener noreferrer" target="_blank">support@indulgepass.co.uk&nbsp;</a></p><p><br></p><p><strong>Address:</strong> IndulgePass Ltd, Barnfield Business Centre, Brunswick Street, Nelson, Lancashire,&nbsp;</p><p>BB9 0HT, United Kingdom&nbsp;</p><p><br></p><p>By registering or using IndulgePass, you confirm that you have read, understood, and agreed to&nbsp;</p><p>these Terms and Conditions.&nbsp;</p><p><br></p><p><br></p>	1	1	2026-04-29 07:15:58	2026-05-02 09:08:14	2026-05-02 09:08:14
5	Vendor Privacy Policy	vendor-privacy-policy	<p>Vendor Privacy Policy</p>	1	1	2026-02-13 10:52:23	2026-05-02 09:18:49	2026-05-02 09:18:49
6	Customer Usage Policy	usage-policy	<p>The use of all IndulgePass products are for the sole use of IndulgePass members who have a&nbsp;valid Membership obtained via the IndulgePass mobile application ( App). All users are subject&nbsp;to the Usage Policy and any terms of use included on the Offers. Users should read the policy&nbsp;carefully prior to use.&nbsp;</p><p>This policy outlines the terms and guidelines for using our app, services, and offers. By using&nbsp;IndulgePass, you agree to the following terms:&nbsp;</p><p>1. Products&nbsp;</p><p>IndulgePass provides access to a variety of exclusive offers and discounts across multiple&nbsp;categories including dining, travel, wellness, retail, and more. Offers are curated and updated&nbsp;regularly to ensure members receive premium value.</p><p>2. Primary Membership&nbsp;</p><p>Each IndulgePass account is tied to a Primary Member—the individual who registers and&nbsp;manages the membership. All usage, benefits, and communications will be associated with this&nbsp;account.&nbsp;</p><p><br></p><p>3. Refunds&nbsp;</p><p>Refunds are only available within a specified refund window (see "Product Back Guarantee"&nbsp;section). Outside of that period, all sales are considered final unless required by local&nbsp;consumer law.&nbsp;</p><p><br></p><p>4. Redeeming Offers&nbsp;</p><p>To redeem an offer:&nbsp;</p><p>• Log into your IndulgePass app.&nbsp;</p><p>• Select the participating merchant.&nbsp;</p><p>• Follow the specific redemption instructions (e.g., scanning a QR code, showing a digital&nbsp;pass, etc.).&nbsp;</p><p>Offers must be redeemed before payment is made and cannot be applied retroactively.&nbsp;</p><p><br></p><p>5. Offer Validity&nbsp;</p><p>Each offer includes specific validity dates and terms of use. Some are single-use; others may be&nbsp;reusable. Expired offers cannot be redeemed or reissued.&nbsp;</p><p><br></p><p>6. Exclusion Days&nbsp;</p><p>Some offers may not be valid on:&nbsp;</p><p>• Public holidays&nbsp;</p><p>• Special occasions (e.g., Valentine's Day, New Year's Eve)&nbsp;• Weekends (where noted)&nbsp;</p><p>Exclusion days vary by merchant. Always check the offer details before planning your visit.&nbsp;</p><p><br></p><p>7. Validity by Category&nbsp;</p><p>Different categories may have varying terms:&nbsp;</p><p>• Casual Dining: Offers may be used daily unless stated otherwise. Group size limits may&nbsp;apply.&nbsp;</p><p>• Fine Dining: Advance booking is recommended. Dress codes may apply.&nbsp;</p><p>• Vehicle Care: Offers may require appointments and are limited to specific services.&nbsp;</p><p>• Retail &amp; Fashion: Offers may exclude sale items or specific brands.&nbsp;</p><p>• Travel: Offers apply to select destinations and providers only. Subject to availability.&nbsp;</p><p>• Child-Friendly: Offers suitable for families; check age restrictions where applicable.&nbsp;</p><p>• Hair &amp; Beauty: Appointment may be required. Some treatments may be excluded.&nbsp;</p><p>• Experiences &amp; Entertainment: Subject to availability. Advance booking may be&nbsp;required.&nbsp;</p><p>• Hotels &amp; Spa: Offers may require minimum stay or weekday use.&nbsp;</p><p>• Gym: Offers may be for trial sessions or limited-time access only.&nbsp;</p><p><br></p><p>8. Users per Membership&nbsp;</p><p>Each membership is intended for individual use. Sharing login credentials is prohibited. Some&nbsp;tiers may allow limited sharing with family members; please refer to your membership plan&nbsp;</p><p>details.&nbsp;</p><p><br></p><p>9. Free Trial Period&nbsp;</p><p>A free trial may be available to new users. During this time, you can access selected offers with&nbsp;no charge. Limit one trial per user/device.&nbsp;</p><p><br></p><p>10. Product Back Guarantee&nbsp;</p><p>We offer a 7-day money-back guarantee from the date of purchase, provided no offers have&nbsp;been redeemed. To request a refund, contact our support team via the app or website.&nbsp;</p><p><br></p><p>11. Reservations&nbsp;</p><p>For certain merchants (especially fine dining, spas, hotels), reservations are required. Failure to&nbsp;make or honour a reservation may result in forfeiture of the offer.&nbsp;</p><p><br></p><p>12. General&nbsp;</p><p>• Offers are subject to change or withdrawal at any time without notice.&nbsp;</p><p>• Misuse or abuse of offers may result in membership suspension or cancellation.&nbsp;</p><p>• IndulgePass is not responsible for service quality or availability at partner venues.&nbsp;</p><p><br></p><p>13. Intellectual Property&nbsp;</p><p>All content within the IndulgePass app—including logos, text, design, and offers—is the&nbsp;intellectual property of IndulgePass and may not be copied, reproduced, or distributed without&nbsp;written permission.&nbsp;</p><p>If you have any questions, please reach out to our support team via the Help section in the app.</p><p>&nbsp;</p><p>14. Contact Us&nbsp;</p><p>For any questions or concerns, please contact:&nbsp;</p><p>Email: <a href="support@indulgepass.co.uk&nbsp;" rel="noopener noreferrer" target="_blank">support@indulgepass.co.uk&nbsp;</a></p><p><br></p><p>Address: IndulgePass Limited, Unit 8, Barnfield Business Centre, Brunswick Street, Nelson, Lancashire,&nbsp;BB9 0HT, United Kingdom&nbsp;</p><p><br></p><p>By registering or using IndulgePass, you confirm that you have read, understood, and agreed to&nbsp;these Terms and Conditions.&nbsp;</p><p><br></p>	1	1	2026-04-25 13:12:24	2026-05-06 20:48:46	\N
4	Vendor terms & conditions	acceptance-of-vendor-terms-conditions	<p>These Vendor Terms &amp; Conditions (“Terms”) govern participation by businesses (“Vendors”<strong>)</strong> in&nbsp;the IndulgePass lifestyle and discount platform (“Platform”) operated by IndulgePass Limited.&nbsp;(“IndulgePass”). By registering as a Vendor or submitting promotional offers to the Platform,&nbsp;you agree to these Terms.&nbsp;</p><p>1. Participation&nbsp;</p><p>1.1 Vendors may list discounts, promotions, and offers (“Offers”) on the Platform for users of&nbsp;IndulgePass (“Users”).&nbsp;</p><p>1.2 IndulgePass reserves the right to approve, modify, or reject any Vendor or Offer at its sole&nbsp;discretion.&nbsp;</p><p>1.3 Vendor participation is non-exclusive; Vendors may promote their business on other&nbsp;platforms.&nbsp;</p><p>2. Vendor Responsibilities&nbsp;</p><p>Vendors agree to:&nbsp;</p><p>• Honour Offers: Ensure all listed discounts or promotions are genuine, valid for a&nbsp;minimum of 3 months and honoured in full when presented by Users.&nbsp;</p><p>• Provide Accurate Information: Supply current business and promotional details and&nbsp;update them promptly if changes occur.&nbsp;</p><p>• Customer Service: Deliver goods and services in a professional manner and treat Users&nbsp;fairly.&nbsp;</p><p>• Compliance: Ensure all Offers and business practices comply with applicable laws,&nbsp;industry regulations, and health/safety standards.&nbsp;</p><p>• Restrictions: Avoid misleading advertising, hidden terms, or unreasonable conditions&nbsp;that would frustrate users.&nbsp;</p><p>3. IndulgePass Responsibilities&nbsp;</p><p>IndulgePass will:&nbsp;</p><p>• Display Vendor Offers on the Platform in the form provided, subject to formatting and&nbsp;editorial adjustments.&nbsp;</p><p>• Promote the Platform and participating Vendors at its discretion.&nbsp;</p><p>• Provide technical support relating to the use of the Platform.&nbsp;</p><p>4. Fees&nbsp;</p><p>4.1 IndulgePass may charge Vendors subscription fees, listing fees, or commissions as agreed&nbsp;</p><p>separately in writing or via Vendor onboarding.&nbsp;</p><p>4.2 IndulgePass reserves the right to change its fee structure with reasonable prior notice.&nbsp;</p><p>5. Intellectual Property&nbsp;</p><p>5.1 Vendors grants IndulgePass a non-exclusive, royalty-free license to use its business name,&nbsp;</p><p>logos, trademarks, and promotional materials for the purpose of displaying offers and&nbsp;promoting the platform.&nbsp;</p><p>5.2 Each Party retains ownership of its respective intellectual property.&nbsp;</p><p>6. Termination&nbsp;</p><p>6.1 Vendors may request removal from the platform at any time by providing written notice.&nbsp;</p><p>6.2 IndulgePass may suspend or remove a vendor or offer immediately if:&nbsp;</p><p>• The Vendor breaches these Terms,&nbsp;</p><p>• The Vendor engages in fraudulent, misleading, or unlawful activity, or&nbsp;</p><p>• IndulgePass determines removal is necessary to protect users or its reputation.&nbsp;</p><p>7. Liability &amp; Indemnity&nbsp;</p><p>7.1 Vendors are solely responsible for their products, services, and offers.&nbsp;</p><p>7.2 IndulgePass is not a seller, manufacturer, or provider of vendor goods or services, and&nbsp;assumes no liability for their quality, safety, or delivery.&nbsp;</p><p>7.3 Vendors agree to indemnify and hold IndulgePass harmless from any claims, damages, or&nbsp;expenses arising out of their Offers, business practices, or breach of these Terms.&nbsp;</p><p>7.4 IndulgePass’s liability under these Terms shall be limited to the total fees paid by the Vendor&nbsp;in the preceding twelve (12) months.&nbsp;</p><p>8. General&nbsp;</p><p>• Independent Parties: IndulgePass and vendors are independent contractors, not&nbsp;partners or agents.&nbsp;</p><p>• Amendments: IndulgePass may update these Terms from time to time; continued&nbsp;participation constitutes acceptance of revised Terms.&nbsp;</p><p>• Governing Law: These Terms are governed by the laws of [jurisdiction].&nbsp;</p><p>• Entire Agreement: These Terms constitute the complete agreement between&nbsp;IndulgePass and the vendor regarding participation in the Platform.&nbsp;</p><p>9. Contact Us&nbsp;</p><p>For any questions or concerns, please contact:&nbsp;</p><p>Email: vendors@indulgepass.co.uk&nbsp;</p><p>Address: IndulgePass Limited, Unit 8, Barnfield Business Centre, Brunswick Street, Nelson,&nbsp;</p><p>Lancashire, BB9 0HT, United Kingdom&nbsp;</p><p>Acceptance&nbsp;</p><p>By registering as a Vendor or submitting an Offer, you confirm that you have read, understood,&nbsp;</p><p>and agree to be bound by these Terms.</p>	1	1	2026-02-12 04:05:34	2026-05-06 20:52:09	\N
2	Customer Privacy Policy	privacy	<p>IndulgePass Limited. (“IndulgePass,” “we,” “us,” or “our”) values your privacy. This Privacy&nbsp;</p><p>Policy explains how we collect, use, share, and protect your personal data when you use the&nbsp;</p><p>IndulgePass app, website, and related services (the “Platform”).&nbsp;</p><p>We process your personal data in accordance with the General Data Protection Regulation&nbsp;</p><p>(GDPR), the UK GDPR, and other applicable privacy laws.&nbsp;</p><p><br></p><p><strong>1. Data We Collect&nbsp;</strong></p><p>We may collect the following categories of personal data:&nbsp;</p><p>• Account Information: name, email address, phone number, password.&nbsp;</p><p>• Profile Details: preferences, demographic details (optional).&nbsp;</p><p>• Payment Data: if you subscribe or purchase services, we process payment details via&nbsp;</p><p>secure third-party payment providers.&nbsp;</p><p>• Usage Data: interactions with the Platform, Offers viewed or redeemed, device&nbsp;</p><p>identifiers, IP address, browser type, app activity logs.&nbsp;</p><p>• Location Data: if you enable location services, we may collect your approximate&nbsp;</p><p>location to show nearby Offers.&nbsp;</p><p>• Communications: messages, support requests, survey responses, or feedback&nbsp;</p><p>provided to us.&nbsp;</p><p>2. How We Use Your Data&nbsp;</p><p>We use your personal data to:&nbsp;</p><p>• Provide, personalize, and improve the Platform.&nbsp;</p><p>• Enable you to view and redeem offers from participating vendors.&nbsp;</p><p>• Process payments and manage subscriptions.&nbsp;</p><p>• Communicate with you about your account, updates, and promotions (with your&nbsp;</p><p>consent where required).&nbsp;</p><p>• Ensure security, prevent fraud, and comply with legal obligations.&nbsp;</p><p>• Analyse trends and improve our services.&nbsp;</p><p>3. Legal Bases for Processing (GDPR)&nbsp;</p><p>We process your personal data under the following legal bases:&nbsp;</p><p>• Contract: to provide the Platform and fulfil our agreement with you.&nbsp;</p><p>• Consent: for marketing communications and optional features (you may withdraw&nbsp;</p><p>consent at any time).&nbsp;</p><p>• Legal Obligation: to comply with financial, tax, or regulatory requirements.&nbsp;</p><p>• Legitimate Interests: to improve our services, prevent misuse, and protect our rights.&nbsp;</p><p>4. How We Share Your Data&nbsp;</p><p>We may share your data with:&nbsp;</p><p>• Vendors: limited information necessary to redeem an Offer (e.g., confirmation that you&nbsp;</p><p>are an active User).&nbsp;</p><p>• Service Providers: trusted third parties that host data, process payments, or provide&nbsp;</p><p>analytics.&nbsp;</p><p>• Legal Authorities: when required to comply with laws or respond to lawful requests.&nbsp;</p><p>• Business Transfers: in the event of a merger, acquisition, or sale of assets.&nbsp;</p><p>We do not sell your personal data.&nbsp;</p><p>5. International Data Transfers&nbsp;</p><p>If your data is transferred outside the European Economic Area (EEA) or UK, we ensure&nbsp;</p><p>adequate safeguards are in place, such as Standard Contractual Clauses or other lawful&nbsp;</p><p>mechanisms.&nbsp;</p><p>6. Data Retention&nbsp;</p><p>We retain personal data only as long as necessary for the purposes outlined in this Policy,&nbsp;</p><p>unless a longer retention period is required by law. When data is no longer needed, it is securely&nbsp;</p><p>deleted or anonymized.&nbsp;</p><p>7. Your Rights (GDPR/UK GDPR)&nbsp;</p><p>You have the following rights regarding your personal data:&nbsp;</p><p>• Access – request a copy of your data.&nbsp;</p><p>• Rectification – correct inaccurate or incomplete data.&nbsp;</p><p>• Erasure – request deletion of your data (“right to be forgotten”).&nbsp;</p><p>• Restriction – limit processing of your data.&nbsp;</p><p>• Portability – request transfer of your data to another service.&nbsp;</p><p>• Objection – object to processing based on legitimate interests or direct marketing.&nbsp;</p><p>• Withdraw Consent – withdraw consent at any time (e.g., unsubscribe from marketing).&nbsp;</p><p>To exercise these rights, contact us at: support@indulgepass.co.uk.&nbsp;</p><p>8. Security&nbsp;</p><p>We use appropriate technical and organizational measures to protect your data against&nbsp;</p><p>unauthorised access, loss, or misuse. However, no system is 100% secure, and we cannot&nbsp;</p><p>guarantee absolute security.&nbsp;</p><p>9. Children’s Privacy&nbsp;</p><p>The Platform is not intended for children under 16. We do not knowingly collect personal data&nbsp;</p><p>from minors without parental consent.&nbsp;</p><p>10. Changes to This Policy&nbsp;</p><p>We may update this Privacy Policy from time to time. Updates will be posted on the Platform&nbsp;</p><p>with a new effective date.&nbsp;</p><p>11. Contact Us&nbsp;</p><p>For questions or to exercise your privacy rights, contact us at:&nbsp;</p><p>IndulgePass Limited&nbsp;</p><p>Email: support@indulgepass.co.uk&nbsp;</p><p>Address: IndulgePass Limited, Unit 8, Barnfield Business Centre, Brunswick Street, Nelson, Lancashire, BB9 0HT, United&nbsp;</p><p>Kingdom&nbsp;</p><p>If you are in the EEA/UK, you also have the right to lodge a complaint with your local data&nbsp;</p><p>protection authority.</p>	1	1	2026-02-01 07:12:14	2026-05-06 20:53:46	\N
1	About us	about-us	<p>IndulgePass is a UK-based lifestyle membership designed to bring luxury, convenience and exclusive experiences into everyday life. Through a single, affordable annual subscription, we connect our members to curated perks across dining, travel, wellness, retail, and entertainment- accessible anytime through our mobile app.</p><p><br></p><p>Our mission is simple: to make indulgence more accessible without compromising on quality. Whether it’s discovering new restaurants, enjoying boutique hotel benefits or unwinding with premium wellness experiences, IndulgePass gives you more ways to elevate your lifestyle for less.</p><p><br></p><p>Built for modern consumers who value experiences over ownership, we offer flexible membership tiers to suit every lifestyle- from casual dining perks to full access to luxury services and exclusive experiences across the UK.</p><p><br></p><p>At IndulgePass, we believe everyone deserves a taste of the exceptional.</p>	1	1	2026-01-31 06:06:24	2026-05-06 21:01:33	\N
7	Customer Terms and Conditions	customer-terms-and-conditions	<p>IndulgePass is a trading name of IndulgePass Limited, registered in England and Wales.&nbsp;</p><p>Welcome to IndulgePass, your gateway to exclusive lifestyle perks, experiences, and discounts&nbsp;</p><p>across the UK. By registering for or using the IndulgePass app or website (collectively, the&nbsp;</p><p>“Service”), you agree to these Terms and Conditions (“Terms”). Please read them carefully&nbsp;</p><p>before use.&nbsp;</p><p>1. About IndulgePass&nbsp;</p><p>IndulgePass is a lifestyle and discount membership platform providing users with access to&nbsp;</p><p>deals, offers, and experiences from partnered venues and retailers (the “Partners”) across&nbsp;</p><p>various categories such as dining, wellness, travel, entertainment, and shopping.&nbsp;</p><p>2. Eligibility&nbsp;</p><p>To use IndulgePass, you must:&nbsp;</p><p>• Be at least 18 years old.&nbsp;</p><p>• Reside in the United Kingdom.&nbsp;</p><p>• Agree to these Terms and our Privacy Policy.&nbsp;</p><p>• Register with accurate, current, and complete information.&nbsp;</p><p>3. Membership &amp; Subscription&nbsp;</p><p>3.1 Subscription Types&nbsp;</p><p>We offer three paid subscription tiers. The availability of offers may vary depending on your&nbsp;</p><p>plan.&nbsp;</p><p>3.2 Payment &amp; Billing&nbsp;</p><p>For paid memberships, fees are billed in advance on an annual basis. By subscribing, you&nbsp;</p><p>authorise us or our third-party payment processor to charge your payment method.&nbsp;</p><p>3.3 Renewal &amp; Cancellation&nbsp;</p><p>Subscriptions automatically renew unless cancelled at least 48 hours before the next billing&nbsp;</p><p>date. You can manage or cancel your subscription in your account settings or through your app&nbsp;</p><p>store.&nbsp;</p><p>4. Using the App and Offers&nbsp;</p><p>4.1 Offer Redemption&nbsp;</p><p>Offers are subject to availability and may be subject to additional terms set by the Partner.&nbsp;</p><p>Always check specific terms before redeeming an offer.&nbsp;</p><p>4.2 Partner Responsibilities&nbsp;</p><p>IndulgePass is not responsible for the delivery, quality, or safety of any goods or services&nbsp;</p><p>provided by our Partners. Any disputes regarding an offer must be addressed directly with the&nbsp;</p><p>relevant Partner.&nbsp;</p><p>4.3 Restrictions&nbsp;</p><p>• Offers cannot be exchanged for cash or combined with other promotions unless stated.&nbsp;</p><p>• Misuse, unauthorised reproduction, or resale of any offer is strictly prohibited.&nbsp;</p><p>5. User Conduct&nbsp;</p><p>You agree not to:&nbsp;</p><p>• Use the app for unlawful or fraudulent purposes.&nbsp;</p><p>• Attempt to reverse-engineer, disrupt, or interfere with the functionality of the Service.&nbsp;</p><p>• Post or transmit any harmful, defamatory, or infringing content.&nbsp;</p><p>We reserve the right to suspend or terminate your account if you violate these Terms.&nbsp;</p><p>6. Intellectual Property&nbsp;</p><p>All content within IndulgePass, including logos, designs, and trademarks, is owned by or&nbsp;</p><p>licensed to IndulgePass and protected under UK intellectual property laws. You may not copy,&nbsp;</p><p>reproduce, or distribute any part of the Service without our written consent.&nbsp;</p><p>7. Limitation of Liability&nbsp;</p><p>IndulgePass is provided “as is” without warranties of any kind. We do not guarantee&nbsp;</p><p>uninterrupted or error-free access. To the maximum extent permitted by law, IndulgePass shall&nbsp;</p><p>not be liable for any direct, indirect, incidental, or consequential damages arising from your use&nbsp;</p><p>of the Service.&nbsp;</p><p>8. Privacy and Data Use&nbsp;</p><p>Your personal information is handled in accordance with our Privacy Policy. By using the&nbsp;</p><p>Service, you consent to the collection and use of your data as described.&nbsp;</p><p>9. Termination&nbsp;</p><p>We may terminate or suspend your account at any time, with or without notice, for conduct that&nbsp;</p><p>we believe violates these Terms or is harmful to other users, us, or third parties.&nbsp;</p><p>You may delete your account at any time via the app or by contacting support at&nbsp;</p><p>support@indulgepass.co.uk.&nbsp;</p><p>10. Changes to Terms&nbsp;</p><p>We reserve the right to update or change these Terms at any time. Changes will be posted on the&nbsp;</p><p>app or website with an updated date. Continued use of the Service after changes constitutes&nbsp;</p><p>your acceptance.&nbsp;</p><p>11. Governing Law&nbsp;</p><p>These Terms are governed by and construed in accordance with the laws of England and Wales.&nbsp;</p><p>Any disputes shall be subject to the exclusive jurisdiction of the courts of England and Wales.&nbsp;</p><p>12. Contact Us&nbsp;</p><p>For any questions or concerns, please contact:&nbsp;</p><p>Email: support@indulgepass.co.uk&nbsp;</p><p>Address: IndulgePass Limited, Unit 8, Barnfield Business Centre, Brunswick Street, Nelson,&nbsp;</p><p>Lancashire, BB9 0HT, United Kingdom&nbsp;</p><p>By registering or using IndulgePass, you confirm that you have read, understood, and agreed to&nbsp;</p><p>these Terms and Conditions.</p><p><br></p>	1	1	2026-04-25 13:22:35	2026-05-08 10:30:18	\N
3	Vendor Terms and Conditions	terms-and-conditions	<p><strong>What is Lorem Ipsum?</strong></p><p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p><p><br></p><p><strong>Why do we use it?</strong></p><p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p><p><br></p><p><strong>Where does it come from?</strong></p><p>Contrary to popular belief, Lorem Ipsum is not simply random text. It has roots in a piece of classical Latin literature from 45 BC, making it over 2000 years old. Richard McClintock, a Latin professor at Hampden-Sydney College in Virginia, looked up one of the more obscure Latin words, consectetur, from a Lorem Ipsum passage, and going through the cites of the word in classical literature, discovered the undoubtable source. Lorem Ipsum comes from sections 1.10.32 and 1.10.33 of "de Finibus Bonorum et Malorum" (The Extremes of Good and Evil) by Cicero, written in 45 BC. This book is a treatise on the theory of ethics, very popular during the Renaissance. The first line of Lorem Ipsum, "Lorem ipsum dolor sit amet..", comes from a line in section 1.10.32.</p><p><br></p><p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>	1	1	2026-02-01 07:13:30	2026-05-02 09:22:43	2026-05-02 09:22:43
100	Vendor Usage Policy	vendor-usage-policy-1	<p>1. Introduction</p><p>This Vendor Usage Policy outlines the rules and guidelines for vendors using the platform to create, promote, and sell coupons. By registering as a vendor, you agree to comply with these terms.</p><p><br></p><p>2. Vendor Eligibility</p><p>Vendors must:</p><p>Provide accurate and complete business information Possess valid licenses/registrations (if applicable)</p><p>Be authorized to sell the products/services listed</p><p><br></p><p>3. Coupon Creation Guidelines</p><p>Vendors are responsible for ensuring that:All offers are accurate, clear, and not misleading Terms &amp; conditions (validity, exclusions, limits) are clearly stated Pricing and discounts are genuine and not artificially inflated Coupons comply with applicable laws and regulations</p>	1	1	2026-05-03 12:43:05	2026-05-03 13:13:04	\N
\.


--
-- Data for Name: contact_us; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.contact_us (id, name, email, subject, message, phone, business_type, vat_number, business_address, is_read, admin_notes, created_at, updated_at, deleted_at) FROM stdin;
1			test	asdasdasd			\N	\N	t	\N	2026-02-09 12:17:14	2026-02-09 12:17:23	\N
2			test	test			\N	\N	f	\N	2026-02-13 11:33:27	2026-02-13 11:33:27	\N
3			ghhh	gghhh			\N	\N	f	\N	2026-02-13 22:50:03	2026-02-13 22:50:03	\N
4	Colling	colling@gmail.com	Want Informatiom	I need Help	\N	\N	\N	\N	f	\N	2026-04-29 08:45:41	2026-04-29 08:45:41	\N
5			fc	xxcv			\N	\N	f	\N	2026-04-30 11:03:05	2026-04-30 11:03:05	\N
6			zxxcvbb	fg the same person who is the same person who is the same person who is the same person who is the same person			\N	\N	f	\N	2026-04-30 11:03:43	2026-04-30 11:03:43	\N
7	sooraj dev	soorajsabu17@yopmail.com	Want Informatiom	I need Help		\N	\N	\N	f	\N	2026-04-30 11:07:36	2026-04-30 11:07:36	\N
8	sooraj dev	soorajsabu17@yopmail.com	Want Informatiom	I need Help		\N	\N	\N	f	\N	2026-05-01 18:04:02	2026-05-01 18:04:02	\N
9			jshshsvsv	sjhdhvdvdbddb			\N	\N	f	\N	2026-05-01 18:06:29	2026-05-01 18:06:29	\N
10	nas	mine@gmail.com	hshshshgsv	jsbsbdbvdvdv		\N	\N	\N	f	\N	2026-05-01 18:15:56	2026-05-01 18:15:56	\N
11	anil008	v@v.com	hi	gehhehueie		\N	\N	\N	f	\N	2026-05-03 06:17:16	2026-05-03 06:17:16	\N
12	anil008	v@v.com	hi	fhjjjjbnnn		\N	\N	\N	f	\N	2026-05-04 13:21:56	2026-05-04 13:21:56	\N
\.


--
-- Data for Name: countries; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.countries (id, name, prefix, dial_code, active, created_at, updated_at, deleted_at) FROM stdin;
1	Afghanistan	AF	93	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
2	Aland Islands	AX	358	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
3	Albania	AL	355	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
4	Algeria	DZ	213	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
5	AmericanSamoa	AS	1684	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
6	Andorra	AD	376	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
7	Angola	AO	244	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
8	Anguilla	AI	1264	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
9	Antarctica	AQ	672	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
10	Antigua and Barbuda	AG	1268	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
11	Argentina	AR	54	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
12	Armenia	AM	374	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
13	Aruba	AW	297	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
14	Australia	AU	61	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
15	Austria	AT	43	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
16	Azerbaijan	AZ	994	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
17	Bahamas	BS	1242	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
18	Bahrain	BH	973	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
19	Bangladesh	BD	880	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
20	Barbados	BB	1246	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
21	Belarus	BY	375	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
22	Belgium	BE	32	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
23	Belize	BZ	501	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
24	Benin	BJ	229	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
25	Bermuda	BM	1441	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
26	Bhutan	BT	975	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
27	Bolivia, Plurinational State of	BO	591	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
28	Bosnia and Herzegovina	BA	387	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
29	Botswana	BW	267	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
30	Brazil	BR	55	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
31	British Indian Ocean Territory	IO	246	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
32	Brunei Darussalam	BN	673	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
33	Bulgaria	BG	359	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
34	Burkina Faso	BF	226	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
35	Burundi	BI	257	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
36	Cambodia	KH	855	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
37	Cameroon	CM	237	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
38	Canada	CA	1	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
39	Cape Verde	CV	238	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
40	Cayman Islands	KY	 345	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
41	Central African Republic	CF	236	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
42	Chad	TD	235	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
43	Chile	CL	56	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
44	China	CN	86	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
45	Christmas Island	CX	61	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
46	Cocos (Keeling) Islands	CC	61	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
47	Colombia	CO	57	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
48	Comoros	KM	269	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
49	Congo	CG	242	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
50	Congo, The Democratic Republic of the Congo	CD	243	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
51	Cook Islands	CK	682	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
52	Costa Rica	CR	506	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
53	Cote d'Ivoire	CI	225	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
54	Croatia	HR	385	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
55	Cuba	CU	53	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
56	Cyprus	CY	357	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
57	Czech Republic	CZ	420	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
58	Denmark	DK	45	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
59	Djibouti	DJ	253	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
60	Dominica	DM	1767	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
61	Dominican Republic	DO	1849	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
62	Ecuador	EC	593	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
63	Egypt	EG	20	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
64	El Salvador	SV	503	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
65	Equatorial Guinea	GQ	240	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
66	Eritrea	ER	291	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
67	Estonia	EE	372	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
68	Ethiopia	ET	251	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
69	Falkland Islands (Malvinas)	FK	500	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
70	Faroe Islands	FO	298	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
71	Fiji	FJ	679	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
72	Finland	FI	358	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
73	France	FR	33	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
74	French Guiana	GF	594	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
75	French Polynesia	PF	689	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
76	Gabon	GA	241	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
77	Gambia	GM	220	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
78	Georgia	GE	995	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
79	Germany	DE	49	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
80	Ghana	GH	233	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
81	Gibraltar	GI	350	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
82	Greece	GR	30	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
83	Greenland	GL	299	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
84	Grenada	GD	1473	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
85	Guadeloupe	GP	590	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
86	Guam	GU	1671	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
87	Guatemala	GT	502	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
88	Guernsey	GG	44	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
89	Guinea	GN	224	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
90	Guinea-Bissau	GW	245	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
91	Guyana	GY	595	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
92	Haiti	HT	509	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
93	Holy See (Vatican City State)	VA	379	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
94	Honduras	HN	504	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
95	Hong Kong	HK	852	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
96	Hungary	HU	36	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
97	Iceland	IS	354	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
98	India	IN	91	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
99	Indonesia	ID	62	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
100	Iran, Islamic Republic of Persian Gulf	IR	98	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
101	Iraq	IQ	964	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
102	Ireland	IE	353	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
103	Isle of Man	IM	44	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
104	Israel	IL	972	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
105	Italy	IT	39	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
106	Jamaica	JM	1876	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
107	Japan	JP	81	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
108	Jersey	JE	44	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
109	Jordan	JO	962	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
110	Kazakhstan	KZ	77	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
111	Kenya	KE	254	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
112	Kiribati	KI	686	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
113	Korea, Democratic People's Republic of Korea	KP	850	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
114	Korea, Republic of South Korea	KR	82	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
115	Kuwait	KW	965	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
116	Kyrgyzstan	KG	996	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
117	Laos	LA	856	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
118	Latvia	LV	371	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
119	Lebanon	LB	961	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
120	Lesotho	LS	266	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
121	Liberia	LR	231	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
122	Libyan Arab Jamahiriya	LY	218	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
123	Liechtenstein	LI	423	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
124	Lithuania	LT	370	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
125	Luxembourg	LU	352	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
126	Macao	MO	853	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
127	Macedonia	MK	389	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
128	Madagascar	MG	261	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
129	Malawi	MW	265	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
130	Malaysia	MY	60	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
131	Maldives	MV	960	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
132	Mali	ML	223	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
133	Malta	MT	356	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
134	Marshall Islands	MH	692	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
135	Martinique	MQ	596	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
136	Mauritania	MR	222	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
137	Mauritius	MU	230	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
138	Mayotte	YT	262	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
139	Mexico	MX	52	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
140	Micronesia, Federated States of Micronesia	FM	691	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
141	Moldova	MD	373	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
142	Monaco	MC	377	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
143	Mongolia	MN	976	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
144	Montenegro	ME	382	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
145	Montserrat	MS	1664	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
146	Morocco	MA	212	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
147	Mozambique	MZ	258	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
148	Myanmar	MM	95	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
149	Namibia	NA	264	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
150	Nauru	NR	674	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
151	Nepal	NP	977	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
152	Netherlands	NL	31	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
153	Netherlands Antilles	AN	599	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
154	New Caledonia	NC	687	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
155	New Zealand	NZ	64	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
156	Nicaragua	NI	505	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
157	Niger	NE	227	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
158	Nigeria	NG	234	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
159	Niue	NU	683	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
160	Norfolk Island	NF	672	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
161	Northern Mariana Islands	MP	1670	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
162	Norway	NO	47	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
163	Oman	OM	968	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
164	Pakistan	PK	92	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
165	Palau	PW	680	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
166	Palestinian Territory, Occupied	PS	970	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
167	Panama	PA	507	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
168	Papua New Guinea	PG	675	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
169	Paraguay	PY	595	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
170	Peru	PE	51	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
171	Philippines	PH	63	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
172	Pitcairn	PN	872	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
173	Poland	PL	48	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
174	Portugal	PT	351	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
175	Puerto Rico	PR	1939	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
176	Qatar	QA	974	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
177	Romania	RO	40	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
178	Russia	RU	7	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
179	Rwanda	RW	250	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
180	Reunion	RE	262	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
181	Saint Barthelemy	BL	590	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
182	Saint Helena, Ascension and Tristan Da Cunha	SH	290	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
183	Saint Kitts and Nevis	KN	1869	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
184	Saint Lucia	LC	1758	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
185	Saint Martin	MF	590	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
186	Saint Pierre and Miquelon	PM	508	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
187	Saint Vincent and the Grenadines	VC	1784	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
188	Samoa	WS	685	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
189	San Marino	SM	378	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
190	Sao Tome and Principe	ST	239	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
191	Saudi Arabia	SA	966	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
192	Senegal	SN	221	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
193	Serbia	RS	381	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
194	Seychelles	SC	248	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
195	Sierra Leone	SL	232	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
196	Singapore	SG	65	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
197	Slovakia	SK	421	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
198	Slovenia	SI	386	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
199	Solomon Islands	SB	677	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
200	Somalia	SO	252	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
201	South Africa	ZA	27	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
202	South Sudan	SS	211	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
203	South Georgia and the South Sandwich Islands	GS	500	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
204	Spain	ES	34	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
205	Sri Lanka	LK	94	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
206	Sudan	SD	249	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
207	Suriname	SR	597	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
208	Svalbard and Jan Mayen	SJ	47	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
209	Swaziland	SZ	268	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
210	Sweden	SE	46	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
211	Switzerland	CH	41	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
212	Syrian Arab Republic	SY	963	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
213	Taiwan	TW	886	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
214	Tajikistan	TJ	992	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
215	Tanzania, United Republic of Tanzania	TZ	255	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
216	Thailand	TH	66	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
217	Timor-Leste	TL	670	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
218	Togo	TG	228	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
219	Tokelau	TK	690	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
220	Tonga	TO	676	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
221	Trinidad and Tobago	TT	1868	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
222	Tunisia	TN	216	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
223	Turkey	TR	90	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
224	Turkmenistan	TM	993	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
225	Turks and Caicos Islands	TC	1649	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
226	Tuvalu	TV	688	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
227	Uganda	UG	256	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
228	Ukraine	UA	380	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
229	United Arab Emirates	AE	971	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
230	United Kingdom	GB	44	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
231	United States	US	1	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
232	Uruguay	UY	598	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
233	Uzbekistan	UZ	998	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
234	Vanuatu	VU	678	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
235	Venezuela, Bolivarian Republic of Venezuela	VE	58	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
236	Vietnam	VN	84	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
237	Virgin Islands, British	VG	1284	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
238	Virgin Islands, U.S.	VI	1340	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
239	Wallis and Futuna	WF	681	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
240	Yemen	YE	967	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
241	Zambia	ZM	260	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
242	Zimbabwe	ZW	263	1	2026-02-12 07:41:01	2026-02-12 07:41:01	\N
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
1	test	cfcfc	0	t	2026-02-09 12:36:45	2026-04-29 12:10:18	2026-04-29 12:10:18	customer
3	What’s the difference between membership tiers?	Indulgepass offers different membership tiers to suit your lifestyle. Higher tiers typically include access to more premium offers, greater savings, and additional perks such as exclusive deals or higher redemption limits. You can compare all tiers directly in the app to find the one that fits you best.	0	t	2026-04-29 12:10:59	2026-04-29 12:10:59	\N	customer
4	Can I upgrade my membership mid-year?	Yes, you can upgrade your membership at any time. When you upgrade, you’ll gain immediate access to the additional benefits of the higher tier. Any price difference will be adjusted based on your current plan.	0	t	2026-04-29 12:11:25	2026-04-29 12:11:25	\N	customer
5	How many times can I use an offer?	Each offer has its own usage terms. Some are one-time use, while others can be redeemed multiple times. You’ll find the exact usage limits clearly listed in the offer details section.	0	t	2026-04-29 12:11:49	2026-04-29 12:11:49	\N	customer
6	What if a vendor refuses my redemption code?	This is rare, but if it happens, please ensure you’re following the offer’s terms (such as valid times or booking requirements). If everything is correct and the issue persists, contact our support team through the app with the details, and we’ll resolve it as quickly as possible.	0	t	2026-04-29 12:12:13	2026-04-29 12:12:13	\N	customer
7	Can I get a refund on my membership?	Memberships are generally non-refundable once activated. However, if you experience a technical issue or believe there’s been an error, please reach out to our support team and we’ll review your case.	0	t	2026-04-29 12:12:42	2026-04-29 12:12:42	\N	customer
8	How do I save offers for later?	You can tap the “Save” or heart icon on any offer to add it to your saved list. This makes it easy to find your favourite deals later in the app.	0	t	2026-04-29 12:13:10	2026-04-29 12:13:10	\N	customer
9	Why can’t I see certain offers?	Some offers may be exclusive to specific membership tiers, locations, or time periods. Make sure your app is updated, location services are enabled and check your membership level to ensure you have access to all available offers.	0	t	2026-04-29 12:13:33	2026-04-29 12:13:33	\N	customer
2	How do I redeem an offer?	Simply open the IndulgePass app, browse to the offer you’d like to use, and tap “Redeem” when you’re ready. Show the redemption screen or code to the vendor staff at the time of purchase. Some offers may require pre-booking, so be sure to check the offer details before redeeming.	0	t	2026-04-29 12:08:52	2026-05-06 21:03:15	\N	customer
10	What is this platform about?	This platform allows vendors to promote their products or services by offering discounted coupons to customers, helping increase sales, visibility, and customer acquisition.	0	f	2026-05-03 12:01:57	2026-05-06 21:05:04	\N	vendor
11	What types of coupons can I create?	You can create:\r\nDiscount coupons (e.g., 20% off)\r\nBuy 1 Get 1 (BOGO) offers\r\nFlat price deals\r\nLimited-time promotional offers	0	f	2026-05-03 13:00:19	2026-05-06 21:05:14	\N	vendor
12	Is there any fee to join?	Free registration (in most cases)\r\nCommission on each coupon sold\r\nOptional paid promotional packages	0	f	2026-05-03 13:01:15	2026-05-06 21:05:26	\N	vendor
\.


--
-- Data for Name: food_hygiene_ratings; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.food_hygiene_ratings (id, title, rating_value, description, status, created_by, updated_by, deleted_at, created_at, updated_at) FROM stdin;
1	Major Improvement Needed	1	\N	1	1	\N	\N	2026-02-09 06:09:45	2026-02-09 06:09:45
2	Improvement Neccessary	2	\N	1	1	\N	\N	2026-02-09 06:10:33	2026-02-09 06:10:33
\.


--
-- Data for Name: home_section_vouchers; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.home_section_vouchers (id, home_section_id, voucher_id, sort_order, created_at, updated_at) FROM stdin;
18	2	21	1	2026-04-30 10:05:19	2026-05-04 11:49:27
21	2	23	2	2026-05-02 11:54:29	2026-05-04 11:49:27
23	2	25	3	2026-05-02 19:08:57	2026-05-04 11:49:27
27	2	35	4	2026-05-04 11:49:27	2026-05-04 11:49:27
8	1	6	1	2026-02-06 13:54:21	2026-05-04 11:49:47
9	1	4	2	2026-02-06 13:54:21	2026-05-04 11:49:47
12	1	8	3	2026-02-14 11:01:19	2026-05-04 11:49:47
13	1	10	4	2026-02-14 11:01:19	2026-05-04 11:49:47
14	1	12	5	2026-02-14 11:01:19	2026-05-04 11:49:47
15	1	11	6	2026-02-14 11:01:19	2026-05-04 11:49:47
28	1	35	7	2026-05-04 11:49:47	2026-05-04 11:49:47
5	3	3	1	2026-02-06 11:30:31	2026-05-04 11:48:08
6	3	5	2	2026-02-06 11:30:31	2026-05-04 11:48:08
7	3	4	3	2026-02-06 11:30:31	2026-05-04 11:48:08
20	3	23	4	2026-05-02 11:52:16	2026-05-04 11:48:08
22	3	24	5	2026-05-02 12:03:04	2026-05-04 11:48:08
24	3	26	6	2026-05-03 12:54:44	2026-05-04 11:48:08
25	3	34	7	2026-05-04 04:14:21	2026-05-04 11:48:08
26	3	35	8	2026-05-04 11:48:08	2026-05-04 11:48:08
\.


--
-- Data for Name: home_sections; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.home_sections (id, title, type, category_id, sort_order, status, created_by, updated_by, created_at, updated_at, deleted_at, icon) FROM stdin;
3	Dining	featured	\N	0	t	1	1	2026-02-06 11:30:31	2026-05-04 11:48:08	\N	177772280969f5e5b936939.png
2	Featured	featured	\N	0	t	1	1	2026-02-06 11:29:50	2026-05-04 11:49:27	\N	177772286969f5e5f593087.png
1	Trending	trending	\N	0	t	1	1	2026-02-05 09:06:52	2026-05-04 11:49:47	\N	17703860616985f28dcd03a.png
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
-- Data for Name: membership_plan_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.membership_plan_categories (id, membership_plan_id, category_id, created_at, updated_at) FROM stdin;
1	1	4	\N	\N
2	1	5	\N	\N
3	2	5	\N	\N
5	3	5	\N	\N
7	3	7	\N	\N
8	3	9	\N	\N
9	3	10	\N	\N
10	3	11	\N	\N
11	2	8	\N	\N
12	2	9	\N	\N
14	2	4	\N	\N
15	3	8	\N	\N
16	3	4	\N	\N
17	2	7	\N	\N
18	2	12	\N	\N
19	3	12	\N	\N
20	3	13	\N	\N
21	3	14	\N	\N
\.


--
-- Data for Name: membership_plans; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.membership_plans (id, title, subtitle, description, price, no_of_days, icon_image, status, created_by, updated_by, deleted_at, created_at, updated_at) FROM stdin;
1	Silver	For The Foodie	<p>For The Foodie</p>	39.99	365	177768894869f56174bf606.png	1	1	1	\N	2026-01-31 07:09:42	2026-05-02 02:31:48
2	Gold	For The Family	<p>For The Family</p>	69.99	365	177768893069f561624596a.png	1	1	1	\N	2026-01-31 10:43:54	2026-05-02 02:32:48
3	Platinum	For The Explorer	<p>For The Explorer</p>	99.99	365	177768891169f5614f7e25b.png	1	1	1	\N	2026-02-01 06:43:35	2026-05-02 02:33:23
\.


--
-- Data for Name: membership_purchases; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.membership_purchases (id, membership_plan_id, purchase_code, price, total, user_id, company_id, note, payment_type, payment_response, is_paid, status, created_by, updated_by, created_at, updated_at) FROM stdin;
1	1	ING-1770190034	19.00	19.00	5	0	\N	5	\N	1	1	5	5	2026-02-04 07:27:14	2026-02-04 07:27:14
2	2	ING-1770208403	49.00	49.00	12	0	\N	1	\N	1	1	12	12	2026-02-04 12:33:23	2026-02-04 12:33:23
3	3	ING-1770224377	99.00	99.00	13	0	\N	1	\N	1	1	13	13	2026-02-04 16:59:37	2026-02-04 16:59:37
4	1	ING-1770267903	19.00	19.00	14	0	\N	1	\N	1	1	14	14	2026-02-05 05:05:03	2026-02-05 05:05:03
5	1	ING-1770420377	19.00	19.00	16	0	\N	1	\N	1	1	16	16	2026-02-06 23:26:17	2026-02-06 23:26:17
6	2	ING-1770420423	49.00	49.00	16	0	\N	1	\N	1	1	16	16	2026-02-06 23:27:03	2026-02-06 23:27:03
7	1	ING-1770444303	19.00	19.00	11	0	\N	1	\N	1	1	11	11	2026-02-07 06:05:03	2026-02-07 06:05:03
8	3	ING-1770461999	99.00	99.00	18	0	\N	1	\N	1	1	18	18	2026-02-07 10:59:59	2026-02-07 10:59:59
9	3	ING-1770614658	99.00	99.00	19	0	\N	1	\N	1	1	19	19	2026-02-09 05:24:18	2026-02-09 05:24:18
10	3	ING-1770615675	99.00	99.00	16	0	\N	1	\N	1	1	16	16	2026-02-09 05:41:15	2026-02-09 05:41:15
11	1	ING-1770889199	19.00	19.00	41	0	\N	1	\N	1	1	41	41	2026-02-12 09:39:59	2026-02-12 09:39:59
12	2	ING-1770889638	49.00	49.00	41	0	\N	1	\N	1	1	41	41	2026-02-12 09:47:18	2026-02-12 09:47:18
13	3	ING-1770901499	99.00	99.00	44	0	\N	1	\N	1	1	44	44	2026-02-12 13:04:59	2026-02-12 13:04:59
14	1	ING-1770909344	19.00	19.00	44	0	\N	1	\N	1	1	44	44	2026-02-12 15:15:44	2026-02-12 15:15:44
15	2	ING-1770925140	49.00	49.00	8	0	\N	1	\N	1	1	8	8	2026-02-12 19:39:00	2026-02-12 19:39:00
16	2	ING-1771011272	49.00	49.00	44	0	\N	1	\N	1	1	44	44	2026-02-13 19:34:32	2026-02-13 19:34:32
17	1	ING-1771049794	19.00	19.00	44	0	\N	1	\N	1	1	44	44	2026-02-14 06:16:34	2026-02-14 06:16:34
18	2	ING-1771056259	49.00	49.00	54	0	\N	1	\N	1	1	54	54	2026-02-14 08:04:19	2026-02-14 08:04:19
19	2	ING-1771063227	49.00	49.00	44	0	\N	1	\N	1	1	44	44	2026-02-14 10:00:27	2026-02-14 10:00:27
20	3	ING-1771088668	99.00	99.00	8	0	\N	1	\N	1	1	8	8	2026-02-14 17:04:28	2026-02-14 17:04:28
21	1	ING-1771214133	19.00	19.00	58	0	\N	1	\N	1	1	58	58	2026-02-16 03:55:33	2026-02-16 03:55:33
22	2	ING-1771214272	49.00	49.00	58	0	\N	1	\N	1	1	58	58	2026-02-16 03:57:52	2026-02-16 03:57:52
23	1	ING-1771224256	19.00	19.00	60	0	\N	1	\N	1	1	60	60	2026-02-16 06:44:16	2026-02-16 06:44:16
24	2	ING-1771224407	49.00	49.00	60	0	\N	1	\N	1	1	60	60	2026-02-16 06:46:47	2026-02-16 06:46:47
25	3	ING-1771249255	99.00	99.00	41	0	\N	1	\N	1	1	41	41	2026-02-16 13:40:55	2026-02-16 13:40:55
26	1	ING-1771253519	19.00	19.00	64	0	\N	1	\N	1	1	64	64	2026-02-16 14:51:59	2026-02-16 14:51:59
27	1	ING-1771255020	19.00	19.00	66	0	\N	1	\N	1	1	66	66	2026-02-16 15:17:00	2026-02-16 15:17:00
28	3	ING-1771255740	99.00	99.00	66	0	\N	1	\N	1	1	66	66	2026-02-16 15:29:00	2026-02-16 15:29:00
29	2	ING-1771321816	49.00	49.00	64	0	\N	1	\N	1	1	64	64	2026-02-17 09:50:16	2026-02-17 09:50:16
30	3	ING-1771694487	99.00	99.00	44	0	\N	1	\N	1	1	44	44	2026-02-21 17:21:27	2026-02-21 17:21:27
31	3	ING-1771772084	99.00	99.00	74	0	\N	1	\N	1	1	74	74	2026-02-22 14:54:44	2026-02-22 14:54:44
32	1	ING-1771774044	19.00	19.00	75	0	\N	1	\N	1	1	75	75	2026-02-22 15:27:24	2026-02-22 15:27:24
33	3	ING-1777282651	99.00	99.00	76	0	\N	1	\N	1	1	76	76	2026-04-27 09:37:31	2026-04-27 09:37:31
34	1	ING-1777287261	19.00	19.00	77	0	\N	1	\N	1	1	77	77	2026-04-27 10:54:21	2026-04-27 10:54:21
35	2	ING-1777288426	49.00	49.00	77	0	\N	1	\N	1	1	77	77	2026-04-27 11:13:46	2026-04-27 11:13:46
36	1	ING-1777291450	19.00	19.00	78	0	\N	1	\N	1	1	78	78	2026-04-27 12:04:10	2026-04-27 12:04:10
37	3	ING-1777291508	99.00	99.00	78	0	\N	1	\N	1	1	78	78	2026-04-27 12:05:08	2026-04-27 12:05:08
38	1	ING-1777546657	19.00	19.00	82	0	\N	1	\N	1	1	82	82	2026-04-30 10:57:37	2026-04-30 10:57:37
39	1	ING-1777704973	39.99	39.99	84	0	\N	1	\N	1	1	84	84	2026-05-02 06:56:13	2026-05-02 06:56:13
40	1	ING-1777711818	39.99	39.99	85	0	\N	1	\N	1	1	85	85	2026-05-02 08:50:18	2026-05-02 08:50:18
41	3	ING-1777724891	99.99	99.99	77	0	\N	1	\N	1	1	77	77	2026-05-02 12:28:11	2026-05-02 12:28:11
42	3	ING-1777724891	99.99	99.99	77	0	\N	1	\N	1	1	77	77	2026-05-02 12:28:11	2026-05-02 12:28:11
43	3	ING-1777724892	99.99	99.99	77	0	\N	1	\N	1	1	77	77	2026-05-02 12:28:12	2026-05-02 12:28:12
44	3	ING-1777724892	99.99	99.99	77	0	\N	1	\N	1	1	77	77	2026-05-02 12:28:12	2026-05-02 12:28:12
45	1	ING-1777894993	39.99	39.99	90	0	\N	1	\N	1	1	90	90	2026-05-04 11:43:13	2026-05-04 11:43:13
46	2	ING-1777896006	69.99	69.99	90	0	\N	1	\N	1	1	90	90	2026-05-04 12:00:06	2026-05-04 12:00:06
47	2	ING-1777928455	69.99	69.99	93	0	\N	1	\N	1	1	93	93	2026-05-04 21:00:55	2026-05-04 21:00:55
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
13	2026_01_06_105500_create_cms_pages_table	2
14	2026_01_31_063657_create_categories_table	3
15	2026_01_31_064209_remove_slug_from_categories_table	4
16	2026_01_31_070150_create_membership_plans_table	5
17	2026_01_31_070252_create_membership_plan_categories_table	5
18	2026_01_31_072735_create_business_types_table	6
19	2026_01_31_085049_add_username_to_users_table	7
20	2026_01_31_085124_create_vendor_details_table	7
21	2026_01_31_085159_create_vendor_categories_table	7
22	2026_01_31_085238_create_vendor_opening_hours_table	7
23	2026_01_31_090807_create_vendor_documents_table	8
24	2026_01_31_100156_create_vouchers_table	9
25	2026_01_31_100257_create_voucher_categories_table	9
26	2026_02_02_080541_add_image_to_categories_table	10
27	2026_02_02_081639_add_image_to_vouchers_table	10
28	2026_02_02_090726_create_temp_users_table	11
29	2026_02_02_095748_add_name_to_temp_users_table	11
30	2026_02_02_110557_add_membership_plan_id_to_users_table	11
31	2026_02_02_113847_create_temp_membership_purchases_table	11
32	2026_02_02_113937_create_membership_purchases_table	11
33	2026_02_02_115443_add_membership_dates_to_users_table	11
34	2026_02_02_120934_add_membership_paid_amount_to_users_table	11
35	2026_02_02_125002_create_vendor_branches_table	11
36	2026_02_02_130446_create_voucher_branches_table	11
37	2026_02_03_052234_create_voucher_favorites_table	12
38	2026_02_03_083823_add_logo_and_banner_to_vendor_details_table	13
39	2026_02_04_054503_add_per_piece_price_to_vouchers_table	14
40	2026_02_04_065720_create_voucher_redemptions_table	15
41	2026_02_04_070300_add_snapshot_fields_to_voucher_redemptions_table	15
42	2026_02_04_074056_create_voucher_redemption_codes_table	16
43	2026_02_05_050955_create_user_notification_preferences_table	17
44	2026_02_05_051751_add_delete_reason_to_users_table	17
45	2026_02_05_052547_add_pending_email_to_users_table	17
46	2026_02_05_062213_add_is_trending_to_vouchers_table	18
47	2026_02_05_063855_add_device_and_location_to_users_table	18
48	2026_02_05_065349_create_banners_table	18
49	2026_02_05_070641_add_is_featured_to_vouchers_table	18
50	2026_02_05_071739_create_home_sections_table	19
51	2026_02_05_071815_create_home_section_vouchers_table	19
52	2026_02_05_074717_add_order_number_to_redemption_tables	19
53	2026_02_05_100725_create_settings_table	20
54	2026_02_06_024039_add_icon_to_categories_table	21
55	2026_02_06_111024_add_icon_to_home_sections_table	22
56	2026_02_09_052959_create_food_hygiene_ratings_table	23
57	2026_02_09_053418_add_food_hygiene_rating_id_and_need_for_approval_to_vendor_details	23
58	2026_02_09_081809_add_vendor_user_id_to_users_table	24
60	2026_02_09_115528_create_contact_us_table	25
61	2026_02_09_122450_create_faqs_table	26
62	2026_02_11_111600_add_social_media_urls_to_vendor_details	27
63	2026_02_12_040549_add_registration_fields_to_vendor_details_table	28
64	2026_02_14_071758_alter_add_is_social_to_users	29
65	2026_04_28_093707_update_vouchers_add_limit_and_schedule_fields	30
66	2026_04_28_093708_update_faqs_add_type_field	31
67	2026_04_28_093709_update_user_add_cover_image_field	32
68	2026_04_28_093710_update_notifications_table	33
69	2026_04_28_093711_update_user_add_notification_fields	33
70	2026_04_28_093712_update_vouchers_add_saving_amount_field	34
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
-- Data for Name: password_reset_tokens; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.password_reset_tokens (email, token, created_at) FROM stdin;
kfc@kfc.com	jRSJLH5JRT8yZ4ePNDzH3kKbawybhYYC50YphkzgZfHMmCyZ0FWH2EFonMdO	2026-02-12 19:25:50
test50@gmail.com	FhOmy4OfN2Dz0X3fxWOrST1q0CQVAhlQ4CgLlLdGsqmEAaw8VSaWI3uw3Spy	2026-02-13 04:57:32
anilnavis@gmail.com	OWwynPHp8foic7Wn6RpozieUayKTnjRXzgBXrQxrNRLlOmcFq9LJJQdUNCGU	2026-02-13 22:29:01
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
1	App\\Models\\User	5	Personal Access Token	ccd73ed96cb9cea6df2bbfbaed8ec262ac525c4826e5971444181422a95e37e9	["*"]	\N	\N	2026-02-02 15:36:11	2026-02-02 15:36:11
2	App\\Models\\User	5	Personal Access Token	2f52b65acfa77b58d72ca5e02a99f0f00387ab249f35b996b1ae5cf23110f1ab	["*"]	\N	\N	2026-02-03 04:17:48	2026-02-03 04:17:48
3	App\\Models\\User	5	Personal Access Token	6734c7db69238d80642016f3d4d3e77a27a92ab8acb7b462ed61671534b004b6	["*"]	\N	\N	2026-02-03 04:29:20	2026-02-03 04:29:20
4	App\\Models\\User	5	Personal Access Token	c3780b354e0b996ceb584c6889913d41baebfca553c30087ccd27513fc82fb1c	["*"]	\N	\N	2026-02-03 10:36:17	2026-02-03 10:36:17
5	App\\Models\\User	5	Personal Access Token	60e897d02bbc770d8542d46dfe310677349bdf64693d261c47596dfb905c7931	["*"]	\N	\N	2026-02-03 11:25:48	2026-02-03 11:25:48
6	App\\Models\\User	6	Personal Access Token	f98f6b513c45dedd98f15eba4dc13043ad35398ec254d09ab35d6cb3705fa5a4	["*"]	\N	\N	2026-02-03 12:21:31	2026-02-03 12:21:31
7	App\\Models\\User	5	Personal Access Token	6feafd16f94223ac13fd10cc222c96cd81a3c47f5530cc9c820b6730ff859fe6	["*"]	\N	\N	2026-02-03 13:52:08	2026-02-03 13:52:08
8	App\\Models\\User	7	Personal Access Token	afea12b6d77c23e855771211674e0cdd278ef6f35c41709a0af2d56c05e5ae42	["*"]	\N	\N	2026-02-03 15:22:17	2026-02-03 15:22:17
9	App\\Models\\User	8	Personal Access Token	8a3c4bdd29b01fd7bf2c345044c367cd44b87b08df0d5c88818a134577049a0c	["*"]	\N	\N	2026-02-04 02:51:48	2026-02-04 02:51:48
10	App\\Models\\User	5	Personal Access Token	53242cc0ba151e7a7c3185d9e319cf50b5ce13e79a76959bfb4dd5ed010f187f	["*"]	\N	\N	2026-02-04 04:45:43	2026-02-04 04:45:43
11	App\\Models\\User	5	Personal Access Token	c80d535764467cb3ab9c87c0c4b5eb1d0187e874cfbbcaa107cf1b4c917b21b5	["*"]	\N	\N	2026-02-04 06:16:39	2026-02-04 06:16:39
12	App\\Models\\User	4	Personal Access Token	2f995bf849c8f93abcfeddae665822614b43526602beae927e9fb326d6565086	["*"]	\N	\N	2026-02-04 07:48:34	2026-02-04 07:48:34
13	App\\Models\\User	9	Personal Access Token	01090b192e5dc0c00ff3859a07a55d4851aeca92d9aba96ab3b1a62b73388565	["*"]	\N	\N	2026-02-04 09:50:45	2026-02-04 09:50:45
14	App\\Models\\User	10	Personal Access Token	be4d35f283cdf90ebb61f7c0a634f292c3f35fb63302a64ae137fd1918872682	["*"]	\N	\N	2026-02-04 09:54:33	2026-02-04 09:54:33
15	App\\Models\\User	11	Personal Access Token	5b53f2008830c2ff5200cc94000c0ec1fe228a88661d945efb764f3a97c8e51e	["*"]	\N	\N	2026-02-04 09:56:27	2026-02-04 09:56:27
16	App\\Models\\User	11	Personal Access Token	033a791789945abef753387457156307d67e892401cf597d3b77cfb5baa08a8b	["*"]	\N	\N	2026-02-04 10:11:57	2026-02-04 10:11:57
17	App\\Models\\User	5	Personal Access Token	f528296944a76b2cec64981df42320ecca294408b38af943d524adaf37ce7998	["*"]	\N	\N	2026-02-04 10:23:56	2026-02-04 10:23:56
18	App\\Models\\User	12	Personal Access Token	03c9a47dc7d059cff101cb4e847507c6986d24c29246bcb0e1b124fd6e026d82	["*"]	\N	\N	2026-02-04 10:25:10	2026-02-04 10:25:10
19	App\\Models\\User	5	Personal Access Token	25e05e19152a3c93c7fb3ce2d8a4b49ea3bd2ee1dd847b57c0e19b02b81fedb2	["*"]	\N	\N	2026-02-04 12:23:08	2026-02-04 12:23:08
20	App\\Models\\User	5	Personal Access Token	aaf73c19c6ecb2b83fd951a750e8957863271807dd2aaf97347701247acc6acd	["*"]	\N	\N	2026-02-04 13:22:43	2026-02-04 13:22:43
21	App\\Models\\User	5	Personal Access Token	905da656a30136112578bcb5178ad9712d62b28905c06e04fb1bc286c0952826	["*"]	\N	\N	2026-02-04 13:22:49	2026-02-04 13:22:49
22	App\\Models\\User	5	Personal Access Token	58ae685124d7efcf8aa882e399e95a6d358e18234cd49c0d074e74722e70a049	["*"]	\N	\N	2026-02-04 13:22:56	2026-02-04 13:22:56
23	App\\Models\\User	5	Personal Access Token	fa94edcd9562ba86cabc3e1932ab3b1c25ad7894eaa38f98e9cccb5ebbcabae0	["*"]	\N	\N	2026-02-04 13:23:04	2026-02-04 13:23:04
24	App\\Models\\User	5	Personal Access Token	d790c54a4819375a65e6fe823319763210d23860c2ad220236de0c0ad18ef7f5	["*"]	\N	\N	2026-02-04 13:23:06	2026-02-04 13:23:06
25	App\\Models\\User	5	Personal Access Token	b221f819cce35f8148383b052b4edccd9f022d17dc0ac0b4ca736371bbd598ab	["*"]	\N	\N	2026-02-04 13:23:09	2026-02-04 13:23:09
26	App\\Models\\User	11	Personal Access Token	1b190b038d4ea2e7effe5455737ae014eb1552b1d040cfb30dcd41139d357336	["*"]	\N	\N	2026-02-04 13:25:23	2026-02-04 13:25:23
27	App\\Models\\User	13	Personal Access Token	676872101518cb71fba0c8e6cbf4c9e18edd5ac1a8b2f2f62d239cf0f27192d5	["*"]	\N	\N	2026-02-04 16:17:18	2026-02-04 16:17:18
28	App\\Models\\User	11	Personal Access Token	476c55ede57c6dab160c2d46537e3c9608ba009ed711a9e2e1bd7e6d35baf1a0	["*"]	\N	\N	2026-02-04 17:53:50	2026-02-04 17:53:50
29	App\\Models\\User	5	Personal Access Token	cfec85aaece08a06ab31d05bfdda3a4728df163d0e953b7fbb32f3b211b84a1f	["*"]	\N	\N	2026-02-05 04:42:34	2026-02-05 04:42:34
30	App\\Models\\User	14	Personal Access Token	3891328076ed4372f26ef76e36128c58599ec044765e3b91095210b28bb26721	["*"]	\N	\N	2026-02-05 05:04:01	2026-02-05 05:04:01
31	App\\Models\\User	15	Personal Access Token	85838a2aa33a22368b48000566e57ec5707f0eea6363520555d34da9b620d0a2	["*"]	\N	\N	2026-02-05 09:41:35	2026-02-05 09:41:35
32	App\\Models\\User	5	Personal Access Token	dff0a756b5aa69930aff76f18de3a175f026e7057e70abb03c57d9684c15ca80	["*"]	\N	\N	2026-02-05 10:18:13	2026-02-05 10:18:13
33	App\\Models\\User	16	Personal Access Token	f5da15b6864e5ed62db12b79e945e65bd3a732d07bd3035f9f5219eafaa2d186	["*"]	\N	\N	2026-02-05 13:18:54	2026-02-05 13:18:54
34	App\\Models\\User	16	Personal Access Token	8e4928584aaf43f7bbe3539096d9c59f78667b0fbec2b2e8615844fe88cd0745	["*"]	\N	\N	2026-02-05 13:19:18	2026-02-05 13:19:18
35	App\\Models\\User	11	Personal Access Token	ab23e0369546f9589f7fca7ad6b953ea35ef0f5f28e0e579f755dedd481870e1	["*"]	\N	\N	2026-02-05 13:42:23	2026-02-05 13:42:23
36	App\\Models\\User	15	Personal Access Token	c88c2ac7e2db2752a9c7806f794edcb9d8704ef151c5f18d052978a11e02bb9d	["*"]	\N	\N	2026-02-05 15:33:37	2026-02-05 15:33:37
37	App\\Models\\User	15	Personal Access Token	1c74e96284b805bb135c13657d822cf51e6ed7626fcb768af7c322e37fc27a3f	["*"]	\N	\N	2026-02-05 17:25:57	2026-02-05 17:25:57
38	App\\Models\\User	15	Personal Access Token	952c19bd5903f416f33641a5ec7fd96b445d119f1883f128f4e6ea1138f8de71	["*"]	\N	\N	2026-02-06 03:41:50	2026-02-06 03:41:50
39	App\\Models\\User	17	Personal Access Token	9f30751780c4b896dc9e677a419c56470a0dc56d2ca977cecb182501928ce5c8	["*"]	\N	\N	2026-02-06 07:01:57	2026-02-06 07:01:57
40	App\\Models\\User	15	Personal Access Token	75f7623778950e37c212f2d0c0ee76f9d36d03c94221bc2a32b8bd3050a138e3	["*"]	\N	\N	2026-02-06 11:45:10	2026-02-06 11:45:10
41	App\\Models\\User	17	Personal Access Token	dbcdb406c94ebaafbfd355dc565068804ee26951b0ee496e3a9f81003134091d	["*"]	\N	\N	2026-02-06 13:07:43	2026-02-06 13:07:43
42	App\\Models\\User	17	Personal Access Token	4b121e7ca2893a36ef7b039fba0c9a67973be4b1b16e3f8dd6eb138a58782f32	["*"]	\N	\N	2026-02-06 14:54:32	2026-02-06 14:54:32
43	App\\Models\\User	11	Personal Access Token	fd299be001e9d96ee20c901c415843a06e86531379ff92465a7e2e3cc2d4e132	["*"]	\N	\N	2026-02-06 15:04:03	2026-02-06 15:04:03
44	App\\Models\\User	15	Personal Access Token	c59e4dbd124d66d9d254bccf1e51f39bc7464a03d8accf60f76c5ce16db933c7	["*"]	\N	\N	2026-02-06 16:58:34	2026-02-06 16:58:34
45	App\\Models\\User	13	Personal Access Token	d6c5bfbd6435e4773ed701b3028d61aadf302229383f37c80a6e30d8ec8e9e7a	["*"]	\N	\N	2026-02-06 17:54:04	2026-02-06 17:54:04
46	App\\Models\\User	15	Personal Access Token	2837b059153b046660c9de918c5de2e671b6f3f8135a70bba8b40a51e73f50e8	["*"]	\N	\N	2026-02-06 18:37:48	2026-02-06 18:37:48
47	App\\Models\\User	16	Personal Access Token	1b0c14626677cfd3a06ba2b9a803a44ade889a81ef233677ed3c3ac0b8eef069	["*"]	\N	\N	2026-02-06 23:25:37	2026-02-06 23:25:37
48	App\\Models\\User	5	Personal Access Token	f4902a9273fba350a8a6fb421d5cf4600fc791ff889f6a4a396541e6a0502e66	["*"]	\N	\N	2026-02-07 03:22:28	2026-02-07 03:22:28
49	App\\Models\\User	15	Personal Access Token	32e4794b8c19c5ff98bd46b82fdcb73d4b4599011922e6aab7cb0ca413604063	["*"]	\N	\N	2026-02-07 05:55:13	2026-02-07 05:55:13
50	App\\Models\\User	11	Personal Access Token	dc6fb9f9f94ea092c66f895ef43a6d9945976a7162c25d836aa644b036abd77a	["*"]	\N	\N	2026-02-07 06:05:47	2026-02-07 06:05:47
51	App\\Models\\User	15	Personal Access Token	b999d40dade9aada37bca26875a110cc3df7c5bc5fe1ccebba79f04833dbc38b	["*"]	\N	\N	2026-02-07 06:06:05	2026-02-07 06:06:05
52	App\\Models\\User	11	Personal Access Token	c7038868e13472655dedf0d2432b7b5c4c69b8634b05602e0eacf19c8abf2c2e	["*"]	\N	\N	2026-02-07 06:19:37	2026-02-07 06:19:37
53	App\\Models\\User	13	Personal Access Token	abf0e6d14ece13f36683247ac023c393ad45587ef0b8d3d202fe1d788a9229bd	["*"]	\N	\N	2026-02-07 06:27:20	2026-02-07 06:27:20
54	App\\Models\\User	11	Personal Access Token	0cff024fd2d323df09ebd199a5a02f9647061ac8fcf4c8014f72325f1f17f2fa	["*"]	\N	\N	2026-02-07 06:31:18	2026-02-07 06:31:18
55	App\\Models\\User	11	Personal Access Token	a7b7d7ea9a6d95792b06daa5b227c0759c713f2c37a9026eefdb4f4aace9fea6	["*"]	\N	\N	2026-02-07 06:41:24	2026-02-07 06:41:24
56	App\\Models\\User	5	Personal Access Token	86ba9a26ba248851b033f6a4dc76cbabb30a57a9cff25f7d464bfeb044968dcd	["*"]	\N	\N	2026-02-07 08:04:28	2026-02-07 08:04:28
57	App\\Models\\User	11	Personal Access Token	a8027c486e59104319663f5950c1bc1bf0863691d2b59b7e22d18a8f519bb221	["*"]	\N	\N	2026-02-07 08:33:49	2026-02-07 08:33:49
58	App\\Models\\User	11	Personal Access Token	22785ad95afc61b9760f2ff8419899e992b715df05c32e19ca231ea67e3e29f2	["*"]	\N	\N	2026-02-07 09:29:39	2026-02-07 09:29:39
59	App\\Models\\User	5	Personal Access Token	e36a2959797d9d38694220514cd449bb17da903717b302b9c62e28a440fb1a9c	["*"]	\N	\N	2026-02-07 09:34:48	2026-02-07 09:34:48
60	App\\Models\\User	5	Personal Access Token	ad3527deacbb693661852814efcb400319a9e64155986fa6da3b07eb05767ecb	["*"]	\N	\N	2026-02-07 10:01:01	2026-02-07 10:01:01
61	App\\Models\\User	5	Personal Access Token	340e87a6ecd7a3ce7369fd4016377995eaf25bcc9978ab184af95726b2f6c42e	["*"]	\N	\N	2026-02-07 10:18:49	2026-02-07 10:18:49
62	App\\Models\\User	18	Personal Access Token	a455825eaf7825d017404503e9fc47b3d7b82cbb56c22c2dda0b910030bb5d26	["*"]	\N	\N	2026-02-07 10:54:24	2026-02-07 10:54:24
63	App\\Models\\User	11	Personal Access Token	ed3c07cc7b958e3b25a3e3cd6be2a88f72d7c05a4640eda48616f9d03e837622	["*"]	\N	\N	2026-02-07 13:48:23	2026-02-07 13:48:23
64	App\\Models\\User	11	Personal Access Token	76b3661afa5efba4cd89be7c79ad049d2481d54a2d32888ab099058b4cbdf94c	["*"]	\N	\N	2026-02-07 13:53:12	2026-02-07 13:53:12
65	App\\Models\\User	5	Personal Access Token	b79528920e5b61395c073bce93e2674e4464d9999c09912a871dc87bb5741316	["*"]	\N	\N	2026-02-07 13:57:28	2026-02-07 13:57:28
66	App\\Models\\User	18	Personal Access Token	e2605aac0b9af646686a9699a1ca77c59f644aec4272cb79f8d38b85064ec697	["*"]	\N	\N	2026-02-07 14:46:28	2026-02-07 14:46:28
67	App\\Models\\User	18	Personal Access Token	9bc4dabfbb69c4614bc592875d1cfe9e1036baeac0a2d00f844cea30151e1f6b	["*"]	\N	\N	2026-02-07 15:00:59	2026-02-07 15:00:59
68	App\\Models\\User	5	Personal Access Token	3e1fdd6a9df66145dd45dbdd05f71e636a3991bad336659e1147a30bf70425da	["*"]	\N	\N	2026-02-07 15:12:07	2026-02-07 15:12:07
69	App\\Models\\User	18	Personal Access Token	b33bd5ce6e90014f9f41357a3ec99815b9e825c63c3093a0881eb9a201583ae9	["*"]	\N	\N	2026-02-07 15:52:39	2026-02-07 15:52:39
70	App\\Models\\User	19	Personal Access Token	90bfdea480c079cd9c214cb436bec0688cc887b1a4506360e6927c495b1176a2	["*"]	\N	\N	2026-02-07 16:04:49	2026-02-07 16:04:49
71	App\\Models\\User	16	Personal Access Token	d80855e06119b74f2be7d5c8c04e6283d0bbe215225ead1e4ea0c3dbf4acee48	["*"]	\N	\N	2026-02-07 17:32:51	2026-02-07 17:32:51
72	App\\Models\\User	16	Personal Access Token	e8f7bc33eb4ca7cc050225fac2b86b469a0381a7b1ea18f0717d4bd917ce8799	["*"]	\N	\N	2026-02-08 07:06:40	2026-02-08 07:06:40
73	App\\Models\\User	5	Personal Access Token	b89d08f36185583925f682b099492b80547bfba96ffaed656e13ec144671094d	["*"]	\N	\N	2026-02-09 05:09:43	2026-02-09 05:09:43
74	App\\Models\\User	27	Personal Access Token	638a88b1a0f708e2486e5534a7b359a873e923a54964c1ea2a60c3d93933cc3a	["*"]	\N	\N	2026-02-09 07:54:54	2026-02-09 07:54:54
75	App\\Models\\User	28	Personal Access Token	f74b5524bd90554c2cedbcc69f1d0404fcb00c2f7ccb588759a99a205a18d6e4	["*"]	\N	\N	2026-02-09 08:06:34	2026-02-09 08:06:34
76	App\\Models\\User	30	Personal Access Token	6c801e78635454dc05793a034681631e93bf0ec298d081fee0c8fca9ce275805	["*"]	\N	\N	2026-02-09 10:33:40	2026-02-09 10:33:40
77	App\\Models\\User	31	Personal Access Token	3c44e81628e407e1ca7e2ac51b382cd47a6b071535fc470314778f181d3ea7a2	["*"]	\N	\N	2026-02-09 10:37:25	2026-02-09 10:37:25
78	App\\Models\\User	32	Personal Access Token	bbe16dd316c942fbc9e45f2d47465e30fd61f3e2a209c70105cc58ac4e6bbfbc	["*"]	\N	\N	2026-02-09 10:40:00	2026-02-09 10:40:00
79	App\\Models\\User	34	Personal Access Token	4a3b9db6005abde85f875f1f65ba04e7da8aaf744b206ac51aeaffed6584e76d	["*"]	\N	\N	2026-02-09 18:06:02	2026-02-09 18:06:02
80	App\\Models\\User	15	Personal Access Token	b160de15e39aacab16ee0e84b8487caefc8049e986cb8d9a4f057db23831c46f	["*"]	\N	\N	2026-02-10 08:13:52	2026-02-10 08:13:52
81	App\\Models\\User	41	Personal Access Token	b030b6977471b2bee63e5403806e08efdab2d10149d3925ca013bcb9e8befd14	["*"]	\N	\N	2026-02-12 09:38:11	2026-02-12 09:38:11
82	App\\Models\\User	18	Personal Access Token	8aceef6fcf5af66a165ff7c25f5b3d6ce3807cdf107f9c3b66b67e9b6cfdad84	["*"]	\N	\N	2026-02-12 12:36:20	2026-02-12 12:36:20
83	App\\Models\\User	18	Personal Access Token	fc5196ea5de5b5a43e37f320aeb7ecd1b3e7a5c92bbafa2f7fa9164137b1d321	["*"]	\N	\N	2026-02-12 12:48:01	2026-02-12 12:48:01
84	App\\Models\\User	28	Personal Access Token	7dbd7c76053a7d9ab3a130daf734922228dc42a388964edbc08f504024e4d458	["*"]	\N	\N	2026-02-12 12:56:07	2026-02-12 12:56:07
85	App\\Models\\User	44	Personal Access Token	5fb4f0656a2967ee2e831e116a9ddbcb3f78f3b115433a913a99e9ffe9fa405d	["*"]	\N	\N	2026-02-12 12:56:47	2026-02-12 12:56:47
86	App\\Models\\User	45	Personal Access Token	c76cb1f4865a4dbb9f41886eadc54a1d54c2bfdac83fdbdac9c46decb443c85b	["*"]	\N	\N	2026-02-12 13:07:09	2026-02-12 13:07:09
87	App\\Models\\User	44	Personal Access Token	27e6c3cb8997dde7a792242755c05e529f5407c867fe666b727336af26e8e6a4	["*"]	\N	\N	2026-02-12 15:03:04	2026-02-12 15:03:04
88	App\\Models\\User	4	Personal Access Token	9f8c5fde578863f5f4bc824de4cc45d7b92e2d4dbae2a44d3c7136f16af3288e	["*"]	\N	\N	2026-02-12 15:27:13	2026-02-12 15:27:13
89	App\\Models\\User	44	Personal Access Token	dfc9085365d3a3e0eab538a6b46980c3929a680779d540e772f76a7897823e05	["*"]	\N	\N	2026-02-12 16:22:09	2026-02-12 16:22:09
90	App\\Models\\User	4	Personal Access Token	2937ca30eb5bfe1b93b88f1f1cb7b39110ed18ce34d6bf02c832017bb017fc66	["*"]	\N	\N	2026-02-12 16:23:18	2026-02-12 16:23:18
91	App\\Models\\User	44	Personal Access Token	3b15ad268f6527579b21da30a6628b9502e09fba7d27bb33063796dc92b45b45	["*"]	\N	\N	2026-02-12 17:09:55	2026-02-12 17:09:55
92	App\\Models\\User	4	Personal Access Token	d7745f1bded4a537579a135e55a72916ac9547158dd3655eae016ceb40d5e309	["*"]	\N	\N	2026-02-12 17:10:37	2026-02-12 17:10:37
93	App\\Models\\User	33	Personal Access Token	ec3dd140a0631aea80ccf7f11f88e97750452886bacefa5862e30ce9a3e53bbe	["*"]	\N	\N	2026-02-12 17:32:17	2026-02-12 17:32:17
94	App\\Models\\User	44	Personal Access Token	87e042c22d00a811f9f18fb8de0b1ea7723fb86a6f1fe9f079589d8a8fe1be36	["*"]	\N	\N	2026-02-12 17:35:34	2026-02-12 17:35:34
95	App\\Models\\User	18	Personal Access Token	efc6cab929d8cea6e8cbd0c4250999378b187e86629a620719bc17e0051c67e5	["*"]	\N	\N	2026-02-12 19:11:40	2026-02-12 19:11:40
96	App\\Models\\User	44	Personal Access Token	c446da9ed082c67f994c1a66015aeed06eb78ace06110afb24fdb7b038b6c437	["*"]	\N	\N	2026-02-12 19:20:42	2026-02-12 19:20:42
97	App\\Models\\User	8	Personal Access Token	bba8048002ce00809828beae3e7c9c70489e443f04ac22a5d6c5a1768a770eef	["*"]	\N	\N	2026-02-12 19:34:36	2026-02-12 19:34:36
98	App\\Models\\User	4	Personal Access Token	a4b1fe12789d55642433623138f9d2ca0ab65de05d13ac79481786b34db9b61d	["*"]	\N	\N	2026-02-12 20:00:39	2026-02-12 20:00:39
99	App\\Models\\User	8	Personal Access Token	1889e3527535b4eb2ddf4ce4c0d33f832658fda099538b441f3227fd09185d36	["*"]	\N	\N	2026-02-12 20:03:31	2026-02-12 20:03:31
100	App\\Models\\User	4	Personal Access Token	173772069d52f26ad5803a1af12f8e4fb469b235e9868deb605cb62022964249	["*"]	\N	\N	2026-02-12 20:25:32	2026-02-12 20:25:32
101	App\\Models\\User	4	Personal Access Token	ef56fe27c3211e38777a194c31801ca144602fea784fa0e79e7934261446fb66	["*"]	\N	\N	2026-02-13 05:10:58	2026-02-13 05:10:58
102	App\\Models\\User	44	Personal Access Token	54e69d0d7540e0f9754719b719e9daf42339ee79b9974899f7b7445fe36e9bc6	["*"]	\N	\N	2026-02-13 06:51:05	2026-02-13 06:51:05
103	App\\Models\\User	33	Personal Access Token	5ae242859c1b83189b87e2162fa5a0ae6115e386eb2769c00cf4774a6ceab4ed	["*"]	\N	\N	2026-02-13 10:19:14	2026-02-13 10:19:14
104	App\\Models\\User	5	Personal Access Token	52ec859342ecb7c4e972611a388e283ca1d48ea0be30bc67c7a3d0d94a781f23	["*"]	\N	\N	2026-02-13 10:49:23	2026-02-13 10:49:23
105	App\\Models\\User	4	Personal Access Token	b756b4c3e4c4e0bb226c35a1f16ce62e44e7a583147beecaa8af1f1716f447ec	["*"]	\N	\N	2026-02-13 10:50:22	2026-02-13 10:50:22
106	App\\Models\\User	4	Personal Access Token	5d2345b694714ec27d6e13d30b6b6755c73136519669b5b48ffb13475765d7a0	["*"]	\N	\N	2026-02-13 11:42:46	2026-02-13 11:42:46
107	App\\Models\\User	4	Personal Access Token	381616e647fce20f436490ea4cc754be4e31b2b6752ebc8d5a200a35d3b5ac6b	["*"]	\N	\N	2026-02-13 11:46:07	2026-02-13 11:46:07
108	App\\Models\\User	49	Personal Access Token	a005bce43a67977af200ba7ec474c2f98842945ec783f1f80b61a2cf5933e914	["*"]	\N	\N	2026-02-13 11:47:41	2026-02-13 11:47:41
109	App\\Models\\User	44	Personal Access Token	dba81355700df02f1d98c299c35f9022b36d922a93ceae54a165d765fa18b659	["*"]	\N	\N	2026-02-13 12:18:36	2026-02-13 12:18:36
110	App\\Models\\User	4	Personal Access Token	622e5213611d32b4b00d25e7a99475c1d6c27f98ab3d2ff3b85ec1299e7d8a77	["*"]	\N	\N	2026-02-13 12:26:40	2026-02-13 12:26:40
111	App\\Models\\User	44	Personal Access Token	a460dfa66abcceaebb85e800482664437cd1feebb714a148f6af381779746f5b	["*"]	\N	\N	2026-02-13 12:38:06	2026-02-13 12:38:06
112	App\\Models\\User	33	Personal Access Token	95c8d57f44e6a0230df1bb759da6768ff9c9f19e9203d339fec6e902950df398	["*"]	\N	\N	2026-02-13 13:26:20	2026-02-13 13:26:20
113	App\\Models\\User	33	Personal Access Token	63a42c65ab7797a31d2217a8858aa0a8a408d86f9f73dbc3087516f4708abe16	["*"]	\N	\N	2026-02-13 17:16:40	2026-02-13 17:16:40
114	App\\Models\\User	50	Personal Access Token	8b7fb46ac59ed3a5ab562644ece75f8e53b99375332678e95a16725104f1a75f	["*"]	\N	\N	2026-02-13 18:47:29	2026-02-13 18:47:29
115	App\\Models\\User	44	Personal Access Token	c80e7dc9df73af957f06e184d59a610d8f63201cfd2c65c90533b7c4e6482fae	["*"]	\N	\N	2026-02-13 18:53:22	2026-02-13 18:53:22
116	App\\Models\\User	8	Personal Access Token	b117f28b9a489bf62722fcd242a9ef6c9bf4262ca80674a9d0674370f6205994	["*"]	\N	\N	2026-02-13 22:31:28	2026-02-13 22:31:28
117	App\\Models\\User	4	Personal Access Token	e22ece32be433962bccc8645bae51e115162847c0902be895c29cf852a411b5c	["*"]	\N	\N	2026-02-13 23:18:11	2026-02-13 23:18:11
118	App\\Models\\User	51	Personal Access Token	592a2da452bc279f1cc6cb449df0ecb54fd86384f2b9461874f0e83abc95618f	["*"]	\N	\N	2026-02-13 23:38:21	2026-02-13 23:38:21
119	App\\Models\\User	8	Personal Access Token	b6c178040c636746d9585f93b227647e53bc0bd42f394bdb10f255e8ce91b3f8	["*"]	\N	\N	2026-02-13 23:58:40	2026-02-13 23:58:40
120	App\\Models\\User	51	Personal Access Token	0b27ea4c6f51c08b8c712d0c602333ea93bee355de0f553af278129581736b90	["*"]	\N	\N	2026-02-14 00:05:12	2026-02-14 00:05:12
121	App\\Models\\User	8	Personal Access Token	41efa47edab45b0c488e4cf9841294f343b8401a1fffe35866f13941981c7a4b	["*"]	\N	\N	2026-02-14 00:09:31	2026-02-14 00:09:31
122	App\\Models\\User	51	Personal Access Token	eebb8eef44d5e16315061b6fdbeb9e5f6fac6e13a95058b9596dd4188c23985e	["*"]	\N	\N	2026-02-14 02:52:16	2026-02-14 02:52:16
123	App\\Models\\User	8	Personal Access Token	6bb294cf88b10c4344950edd857aef22824e48079ed39a96cf7a00ed2dc39ec7	["*"]	\N	\N	2026-02-14 02:55:18	2026-02-14 02:55:18
124	App\\Models\\User	51	Personal Access Token	f5b7b354afa36f8a8c361776f79084416b908fd044d0ca0980cbc2f27338f6c2	["*"]	\N	\N	2026-02-14 02:56:45	2026-02-14 02:56:45
125	App\\Models\\User	8	Personal Access Token	48c9ef5822ad97395e284cd687a4683021b054db63d5b1117d17451e248e6ad5	["*"]	\N	\N	2026-02-14 03:00:34	2026-02-14 03:00:34
126	App\\Models\\User	33	Personal Access Token	a60b017da6c139260b7bbb71b0645f155c77207c36b0b3fe17f7aef35045829f	["*"]	\N	\N	2026-02-14 03:49:33	2026-02-14 03:49:33
127	App\\Models\\User	44	Personal Access Token	6e5cbe499254692faba5c52a13e6fdd122dc31aeb2909a4ba34220c9ad9beecd	["*"]	\N	\N	2026-02-14 06:13:55	2026-02-14 06:13:55
128	App\\Models\\User	8	Personal Access Token	b57af979616df381a57b788c3c742e891ee2cd2383b16f64f2f08d505e40e80d	["*"]	\N	\N	2026-02-14 06:53:30	2026-02-14 06:53:30
129	App\\Models\\User	52	Personal Access Token	3beeaf5a05b9537f58462efa3c008ecef60558f0babf40be54cee13351881b53	["*"]	\N	\N	2026-02-14 07:51:17	2026-02-14 07:51:17
130	App\\Models\\User	53	Personal Access Token	2e30e97fa492cb914776bf5de289249adfdb1c6aaac3e3946dfcac159fc033cc	["*"]	\N	\N	2026-02-14 07:56:32	2026-02-14 07:56:32
131	App\\Models\\User	54	Personal Access Token	4eef4680d309103ff9db8a7595addf3809643a00cac29bb9a075a1a02f304057	["*"]	\N	\N	2026-02-14 08:03:45	2026-02-14 08:03:45
132	App\\Models\\User	55	Personal Access Token	c427b56d05363147bf3483781812d82349805cda69d5970ee4fedfef433c5be7	["*"]	\N	\N	2026-02-14 08:40:29	2026-02-14 08:40:29
133	App\\Models\\User	44	Personal Access Token	8edabe92b3c12a461a26a3d0deb35dda771f12b8c3f1e58580d3234919fb5e4b	["*"]	\N	\N	2026-02-14 08:53:15	2026-02-14 08:53:15
134	App\\Models\\User	49	Personal Access Token	0519483fda81685d7749043caf5548f7862132ee447b4a8909c5838c72a0010b	["*"]	\N	\N	2026-02-14 09:20:01	2026-02-14 09:20:01
135	App\\Models\\User	56	Personal Access Token	dee105591079ba2ef5c83ad1d3edabc06aa2c7b4628e9ea4583fcb82454e8366	["*"]	\N	\N	2026-02-14 09:29:44	2026-02-14 09:29:44
136	App\\Models\\User	56	Personal Access Token	d2fcd7bb037563fd0a3a090edd885ab6114d15c21d2582707fbe95c29c5c203a	["*"]	\N	\N	2026-02-14 09:29:48	2026-02-14 09:29:48
137	App\\Models\\User	55	Personal Access Token	4e09d1fc19be796c258fc034acb42a0daf453e71eecbe9a467960c5e7c50e716	["*"]	\N	\N	2026-02-14 09:30:58	2026-02-14 09:30:58
138	App\\Models\\User	49	Personal Access Token	90d236a3a6beceefc7626d9d3d17264dae93a98ee16c2a53d77119a52256dac9	["*"]	\N	\N	2026-02-14 09:32:12	2026-02-14 09:32:12
139	App\\Models\\User	44	Personal Access Token	89bc94a44f7f4717fddf504114a0b32f67685ea61e815e442d5c23779b78713a	["*"]	\N	\N	2026-02-14 09:38:57	2026-02-14 09:38:57
140	App\\Models\\User	4	Personal Access Token	d54a300a54f0d38940b64761db6483f8a477931ca163706afd43f8b8b14fb323	["*"]	\N	\N	2026-02-14 10:01:23	2026-02-14 10:01:23
141	App\\Models\\User	51	Personal Access Token	eacf64a584e8f0f358f654d42295e240071187062d19e57370ff13c9bc03bb8d	["*"]	\N	\N	2026-02-14 10:28:05	2026-02-14 10:28:05
142	App\\Models\\User	4	Personal Access Token	fa44db4edb25d6f987a0fef1a1717ba72a0eef94577e44106a4fd3820ea75270	["*"]	\N	\N	2026-02-14 10:29:21	2026-02-14 10:29:21
143	App\\Models\\User	4	Personal Access Token	bf14b663946d7dfed4bad4ba1fd891131864fb2f864121018dacdc97ced67f3c	["*"]	\N	\N	2026-02-14 10:41:47	2026-02-14 10:41:47
144	App\\Models\\User	55	Personal Access Token	c4e98276f26b05524e6035ca4195f53568b8d58bbfd7247740402acc1efd4386	["*"]	\N	\N	2026-02-14 10:42:30	2026-02-14 10:42:30
145	App\\Models\\User	44	Personal Access Token	9a1c4f9a42b4cdfa8c2a1ff0a41fd779870fe75637353438178765cbdb33292d	["*"]	\N	\N	2026-02-14 11:25:28	2026-02-14 11:25:28
146	App\\Models\\User	51	Personal Access Token	b06f9ae00f27886b2ad79e5b841c83619f1a7d6e04af78ccebbc20e3b18538d1	["*"]	\N	\N	2026-02-14 16:24:55	2026-02-14 16:24:55
147	App\\Models\\User	4	Personal Access Token	f4f9cc785bf95686a6791bb46099cf836db3faac6b7de275ddee9a076b8a6b78	["*"]	\N	\N	2026-02-14 16:26:47	2026-02-14 16:26:47
148	App\\Models\\User	4	Personal Access Token	5287dc9b4a4cd7df461a4e342054461b420a49a82994214fd189b0a63c112085	["*"]	\N	\N	2026-02-14 16:28:41	2026-02-14 16:28:41
149	App\\Models\\User	8	Personal Access Token	b092956eb299fbf38fba9baf71eee7de942eef4b3a310fc562dfc37f733a2aa9	["*"]	\N	\N	2026-02-14 16:58:20	2026-02-14 16:58:20
150	App\\Models\\User	51	Personal Access Token	71dd853199dfeca9e469c3d31f25135bd4f5c553bd42b417406873f57e433cca	["*"]	\N	\N	2026-02-14 16:59:10	2026-02-14 16:59:10
151	App\\Models\\User	51	Personal Access Token	60af520859c6b72d93d0ce2a001b5b4408414a6de818ba22b6ea836ae697a9e0	["*"]	\N	\N	2026-02-14 17:09:46	2026-02-14 17:09:46
152	App\\Models\\User	44	Personal Access Token	4a28ccb24c69961b95347f0acb21e72b4ce29774ec21ec9de69603978093e013	["*"]	\N	\N	2026-02-14 17:10:50	2026-02-14 17:10:50
153	App\\Models\\User	54	Personal Access Token	9f559fdee721d81a81fdd35474fb24351abdf99caee84b74dcf4df18a6d84286	["*"]	\N	\N	2026-02-14 17:12:45	2026-02-14 17:12:45
154	App\\Models\\User	49	Personal Access Token	9d097a8bb14bb574cf996d8dc6ae2d149478c578790a933010b3b08c86b5c61c	["*"]	\N	\N	2026-02-14 18:02:45	2026-02-14 18:02:45
155	App\\Models\\User	4	Personal Access Token	21da47e10d6f173449aacafd9086a15f457e5cfe70b07312a6f3422fc578f3ea	["*"]	\N	\N	2026-02-14 18:13:45	2026-02-14 18:13:45
156	App\\Models\\User	8	Personal Access Token	147b3d49e38b0abef579dab29b5f256c5b58792a8e800ea06fa77903da8bfdf9	["*"]	\N	\N	2026-02-14 18:20:22	2026-02-14 18:20:22
157	App\\Models\\User	54	Personal Access Token	e332c2f06e6b792cb939d4dedb16af35dc0c4320dc62e5599f86576a5479d832	["*"]	\N	\N	2026-02-14 18:22:32	2026-02-14 18:22:32
158	App\\Models\\User	4	Personal Access Token	a720a415b54b4fde9530c1e35d325e0d7f8f59fe164c9353928d39905da2ccc3	["*"]	\N	\N	2026-02-14 18:31:17	2026-02-14 18:31:17
159	App\\Models\\User	8	Personal Access Token	1ccaf94b0cbe434bb228ec226606c2b0245b1a01c5569436dffcedf6de46abb2	["*"]	\N	\N	2026-02-15 11:51:12	2026-02-15 11:51:12
160	App\\Models\\User	44	Personal Access Token	ca063b8b02a4ac16fed94521f3c92597a70d8d69411d4f1bf7678af45a2406f5	["*"]	\N	\N	2026-02-15 14:14:10	2026-02-15 14:14:10
161	App\\Models\\User	44	Personal Access Token	f332219ec743fd469bf23c171e9782054f02a20c2e5b756a1177abdd85ff730b	["*"]	\N	\N	2026-02-15 14:29:19	2026-02-15 14:29:19
162	App\\Models\\User	44	Personal Access Token	f6899678608af09b34179dcf233f985fedf1de226a034a6996d7982c490fb55f	["*"]	\N	\N	2026-02-15 14:30:35	2026-02-15 14:30:35
163	App\\Models\\User	49	Personal Access Token	0ccbbbeb1411d79b0952c78d2ec5f996a87ef6eb61f542ac91319a05d257f242	["*"]	\N	\N	2026-02-15 14:31:41	2026-02-15 14:31:41
164	App\\Models\\User	49	Personal Access Token	2c1dd8a44230512cbde80e6a67f0f428e66b730b9b735f2f0da347329fad039b	["*"]	\N	\N	2026-02-15 14:46:44	2026-02-15 14:46:44
165	App\\Models\\User	57	Personal Access Token	9091cd4bafd8a31acb14073d6f03dd8910f1a9229eefc831a3fbee8043602fc4	["*"]	\N	\N	2026-02-15 15:15:09	2026-02-15 15:15:09
166	App\\Models\\User	57	Personal Access Token	4f09a9e0bed88d15b0812d28da01c6d3f638d2c061df244d8ef76bcb07f8cb7e	["*"]	\N	\N	2026-02-15 15:18:34	2026-02-15 15:18:34
167	App\\Models\\User	57	Personal Access Token	1f423216d0f13ef868299ad50fb2f1f829e8ee6397a223de31714e13cc2bacbd	["*"]	\N	\N	2026-02-15 15:23:55	2026-02-15 15:23:55
168	App\\Models\\User	4	Personal Access Token	6539c0d8d6c91fc87df2b6c5bbb30a98d6adc6edfeabb353a44783c15e5c65af	["*"]	\N	\N	2026-02-15 15:25:09	2026-02-15 15:25:09
169	App\\Models\\User	8	Personal Access Token	695ea0932f9d5b5843fbf4edd2a9b3fc9e480518b4fcb9729937d57e79bdd6c2	["*"]	\N	\N	2026-02-15 15:34:12	2026-02-15 15:34:12
170	App\\Models\\User	57	Personal Access Token	80a577a16a722d5833b0e3966cf40234bcc8911755b885b3f366343061d11777	["*"]	\N	\N	2026-02-15 22:42:20	2026-02-15 22:42:20
171	App\\Models\\User	58	Personal Access Token	a32171680db301b28d7c6705ae55786856c38424aae99fa2b392c980dfa0f6b1	["*"]	\N	\N	2026-02-16 03:54:36	2026-02-16 03:54:36
172	App\\Models\\User	59	Personal Access Token	2a8bb1b21a544f4df04e20379428c939fa6eee01ff488234ff225cdfcb22e35e	["*"]	\N	\N	2026-02-16 04:01:00	2026-02-16 04:01:00
173	App\\Models\\User	60	Personal Access Token	3dd046e6d2a37f75808de76c8b7f7ce0a80eec69e9af1e16d5c774e1cd0a5cc0	["*"]	\N	\N	2026-02-16 04:37:55	2026-02-16 04:37:55
174	App\\Models\\User	18	Personal Access Token	cbbffe1a8935b03ffa380e833a6a20cd7e46c0f32d7ef5c8bd22030c4f6a6898	["*"]	\N	\N	2026-02-16 04:43:40	2026-02-16 04:43:40
175	App\\Models\\User	4	Personal Access Token	d3a9d8dc938d19dbfb47cff387a4356ff79ce515a75b9de5b8d7e2c46ccfd5d1	["*"]	\N	\N	2026-02-16 05:02:22	2026-02-16 05:02:22
176	App\\Models\\User	60	Personal Access Token	07c7d23a51487cc90f09d2468f99f951da9c02b4cb0011439d1ad20c6068854e	["*"]	\N	\N	2026-02-16 05:35:31	2026-02-16 05:35:31
177	App\\Models\\User	34	Personal Access Token	89503b877b48f2494c1f95388bdb3fa7143a383cffd8521a67e2a35f41c95bfa	["*"]	\N	\N	2026-02-16 08:34:57	2026-02-16 08:34:57
178	App\\Models\\User	41	Personal Access Token	17ebed3d27dae94d664dd8673241409897671f9229d2cf4194855b7e8126c5ae	["*"]	\N	\N	2026-02-16 08:36:48	2026-02-16 08:36:48
179	App\\Models\\User	57	Personal Access Token	48e160dd02233a4c5b3d15a492f9547cfcfae463478e2d4db31cf7fbe5c1cfed	["*"]	\N	\N	2026-02-16 09:10:33	2026-02-16 09:10:33
180	App\\Models\\User	4	Personal Access Token	ea462ddcaae51d35892d59497d68eda68448d01fc0b4f89a0e88ec27730208d5	["*"]	\N	\N	2026-02-16 10:30:02	2026-02-16 10:30:02
181	App\\Models\\User	57	Personal Access Token	fe9a635a63f2c82faeb207c55a30114e1dd17d268470d675294fe4b8ed7bce86	["*"]	\N	\N	2026-02-16 10:31:16	2026-02-16 10:31:16
182	App\\Models\\User	44	Personal Access Token	c5e5d2faa465ac67bcae25e9ffc8637d238c4ca846237c87cbe3555ac13c5d42	["*"]	\N	\N	2026-02-16 10:34:49	2026-02-16 10:34:49
183	App\\Models\\User	4	Personal Access Token	a0801babc0a76483dd564217183fb0f34844dcf9e6785f8e58f435f2bf9da196	["*"]	\N	\N	2026-02-16 10:35:15	2026-02-16 10:35:15
184	App\\Models\\User	62	Personal Access Token	d978ff21b51402ee44fd404a0a7089c8910da71b7181784f3e1df1d295682b67	["*"]	\N	\N	2026-02-16 10:40:09	2026-02-16 10:40:09
185	App\\Models\\User	18	Personal Access Token	5c8c43fa44ffc8ed0e05a47884c21c686e5199eebb9e9151c6e175ee88a5ad29	["*"]	\N	\N	2026-02-16 10:42:00	2026-02-16 10:42:00
186	App\\Models\\User	49	Personal Access Token	28f1ff9ffdc984989d59cc07d7e2bfb1ddfa55fb30a452fba7ed252cea2299e1	["*"]	\N	\N	2026-02-16 12:14:54	2026-02-16 12:14:54
187	App\\Models\\User	41	Personal Access Token	5bfd0e3b771b474884ae874158b0dfe929127cee7dd79306c7ed865f16e171e7	["*"]	\N	\N	2026-02-16 13:57:38	2026-02-16 13:57:38
188	App\\Models\\User	4	Personal Access Token	114cb74881a6fbdf309861d64e3d114934029fb60335eb73f6e9a0d6ce98552d	["*"]	\N	\N	2026-02-16 14:02:47	2026-02-16 14:02:47
189	App\\Models\\User	41	Personal Access Token	c1da40f286b369587c59c280aca896207cfebe719487539186b4348e3b8bbdff	["*"]	\N	\N	2026-02-16 14:05:05	2026-02-16 14:05:05
190	App\\Models\\User	64	Personal Access Token	4d43c1562a5efde1ea45399d19b7de33aaf061e7b2e9612ad6dbb9ab6861fff4	["*"]	\N	\N	2026-02-16 14:47:25	2026-02-16 14:47:25
191	App\\Models\\User	21	Personal Access Token	7d01450210fdee62babd12b74ab7ac953eb316b259078f112fad259591203d53	["*"]	\N	\N	2026-02-16 14:47:38	2026-02-16 14:47:38
192	App\\Models\\User	4	Personal Access Token	8a47b779f144358c0feea677901d04b713d5521aaa03cfeb14f776dd2a2ecf3d	["*"]	\N	\N	2026-02-16 14:55:36	2026-02-16 14:55:36
193	App\\Models\\User	66	Personal Access Token	82c4f224040225af03b140d1b5cf04298ae363fd258e82e777088c580d36be00	["*"]	\N	\N	2026-02-16 15:16:15	2026-02-16 15:16:15
194	App\\Models\\User	4	Personal Access Token	3d3006faf4c1f3a31116910c00cb48dad016f4cfcefd844d9d41d666df4f7a2a	["*"]	\N	\N	2026-02-16 15:21:12	2026-02-16 15:21:12
195	App\\Models\\User	66	Personal Access Token	e3de2d3b6015fb9cd6ffc6668021eb739f191b334401a7eb2536a03df620abb2	["*"]	\N	\N	2026-02-16 15:23:01	2026-02-16 15:23:01
196	App\\Models\\User	67	Personal Access Token	4ed9a332d142a8085fbe5106f0a66eaff301f7656873693e6c52102092119669	["*"]	\N	\N	2026-02-16 15:39:15	2026-02-16 15:39:15
197	App\\Models\\User	68	Personal Access Token	89288539b7736ade658a4159bf45c8d9542988afb8ecda625e3484b7c8359893	["*"]	\N	\N	2026-02-16 15:41:29	2026-02-16 15:41:29
198	App\\Models\\User	41	Personal Access Token	6a71208081de72ee9fef721f0402b4cffd48bbb5b410d6014e97f498f1e6735d	["*"]	\N	\N	2026-02-16 15:50:40	2026-02-16 15:50:40
199	App\\Models\\User	68	Personal Access Token	5257ff6e687afc374d51cca033ac3da94572e4d7a7c42e5fda0c3b4e04222e99	["*"]	\N	\N	2026-02-16 15:52:42	2026-02-16 15:52:42
200	App\\Models\\User	41	Personal Access Token	837f40e432d328db93dd2547407b6c07542d2ac56baf77d5f20e7656d66e0b39	["*"]	\N	\N	2026-02-16 15:54:39	2026-02-16 15:54:39
201	App\\Models\\User	4	Personal Access Token	46dea7604fb067501593e0d550593fcd803f8bc3ef54f7dc71d099dcec175b2b	["*"]	\N	\N	2026-02-16 18:40:10	2026-02-16 18:40:10
202	App\\Models\\User	4	Personal Access Token	b3315a2db86fe77f665c98aeab8a775a0a4cfb6cac823db38e189196881aef0d	["*"]	\N	\N	2026-02-16 18:54:30	2026-02-16 18:54:30
203	App\\Models\\User	41	Personal Access Token	54cf5550b947927af54c3efadea0af5438fe0d170a92bbd360f7bb8c606173a9	["*"]	\N	\N	2026-02-16 18:58:05	2026-02-16 18:58:05
204	App\\Models\\User	4	Personal Access Token	13518e919c82ecd39a565e9de8da09ecd663d99a632d10cde71bc86f6d49adaa	["*"]	\N	\N	2026-02-17 09:40:48	2026-02-17 09:40:48
205	App\\Models\\User	64	Personal Access Token	8838639cbafa9ee8bd8bdda395cdd217859adc66469b0ca99684cad6d7fd77d4	["*"]	\N	\N	2026-02-17 09:59:08	2026-02-17 09:59:08
206	App\\Models\\User	4	Personal Access Token	06473260026e6928a194f9527418d493f52caddb53c9a5923f195478b7baeeca	["*"]	\N	\N	2026-02-17 09:59:43	2026-02-17 09:59:43
207	App\\Models\\User	51	Personal Access Token	70f79fdb3a76dd120a9e97107821c9e4345c38c4c2832ca0118474cf72a954e8	["*"]	\N	\N	2026-02-17 10:09:31	2026-02-17 10:09:31
208	App\\Models\\User	4	Personal Access Token	a8baf187566d42fe59ab77a77f71d5ab7358af2d1ce247c31f1921ec9cada441	["*"]	\N	\N	2026-02-17 10:11:58	2026-02-17 10:11:58
209	App\\Models\\User	64	Personal Access Token	3f81dbae1dbd982723329a75e06dad43eb2dbfdf6cea97d0f4159c43a8877331	["*"]	\N	\N	2026-02-17 11:12:07	2026-02-17 11:12:07
210	App\\Models\\User	64	Personal Access Token	4ee8188921ef15c2e4a86d3e250e2a62acd88d2caf5a5c69d93d8591b1fb85e2	["*"]	\N	\N	2026-02-17 11:31:00	2026-02-17 11:31:00
211	App\\Models\\User	4	Personal Access Token	e981defc51d0927e6becd5a3c36b13bc03164b725410b6d14ee9ddf2d0bab4a7	["*"]	\N	\N	2026-02-21 11:39:46	2026-02-21 11:39:46
212	App\\Models\\User	18	Personal Access Token	6a4f29ee95d866218df388b48f321e74a7f7233ccc042682aa1253bda2bdaa83	["*"]	\N	\N	2026-02-21 11:41:45	2026-02-21 11:41:45
213	App\\Models\\User	4	Personal Access Token	95e76199a45ecffb8e4a3ae91bac3d31af51aae1fdc08bbafd3b52c0de432114	["*"]	\N	\N	2026-02-21 12:44:09	2026-02-21 12:44:09
214	App\\Models\\User	4	Personal Access Token	c1bccb37295c4b06d41a78bb17af46dc151188ea612bb9cb76d6a9e3c84eb6e0	["*"]	\N	\N	2026-02-21 17:17:06	2026-02-21 17:17:06
215	App\\Models\\User	18	Personal Access Token	501054d57f140ddd5614b9a6186288a5fb15a3c1f3d9d18e87b9d1743b8a407a	["*"]	\N	\N	2026-02-21 17:20:14	2026-02-21 17:20:14
216	App\\Models\\User	44	Personal Access Token	ce3299d831c1f48f5fc836deecaa1a119d7cd37273b95a6f1e09c337d744dea2	["*"]	\N	\N	2026-02-21 17:20:47	2026-02-21 17:20:47
217	App\\Models\\User	41	Personal Access Token	b5fde3f76c1f6fa6b70df83dd92ce66c457cac21708e27693f9d5aedeebb8b1d	["*"]	\N	\N	2026-02-21 17:27:27	2026-02-21 17:27:27
218	App\\Models\\User	4	Personal Access Token	3a724711213017d3a286f0aa5175306d5c067f2e17585d87a2ba69dd369263de	["*"]	\N	\N	2026-02-21 17:29:32	2026-02-21 17:29:32
219	App\\Models\\User	41	Personal Access Token	7e09381a534a4d0351bc5aafb9e59c89a8f226ff7aa7135469538f37cc332061	["*"]	\N	\N	2026-02-21 17:31:35	2026-02-21 17:31:35
220	App\\Models\\User	44	Personal Access Token	d340563e7d84e72209f0e8349cfd45b0c86ce0536efd1cf139155f4c6c4893c3	["*"]	\N	\N	2026-02-21 17:43:43	2026-02-21 17:43:43
221	App\\Models\\User	4	Personal Access Token	f91246ee76a2bdedacd45a99c3473d0801ddd30e8e807a51ca0477a978322313	["*"]	\N	\N	2026-02-22 14:14:01	2026-02-22 14:14:01
222	App\\Models\\User	74	Personal Access Token	98d25bdd176587e269d89d085ce33aaccb0b56450936c548ed82acdaae8a662b	["*"]	\N	\N	2026-02-22 14:17:20	2026-02-22 14:17:20
223	App\\Models\\User	75	Personal Access Token	c5c828c26c8aeb1f10f52e22403930b23e1b4c291c78be93530c701763948c54	["*"]	\N	\N	2026-02-22 15:25:26	2026-02-22 15:25:26
224	App\\Models\\User	76	Personal Access Token	cee80e04f009769fe298b294c9333cda7ea6555cce3415e468daab73c4d61096	["*"]	\N	\N	2026-04-27 09:37:03	2026-04-27 09:37:03
225	App\\Models\\User	77	Personal Access Token	549af51d952705b684ee420b31fbb8b886ad06a90a46e5fcf3dc02b78c451cfb	["*"]	\N	\N	2026-04-27 10:11:55	2026-04-27 10:11:55
226	App\\Models\\User	77	Personal Access Token	e41422509586d08043c603651766618ddda4c37a9152e81154126e9ba77a4f61	["*"]	\N	\N	2026-04-27 10:50:06	2026-04-27 10:50:06
227	App\\Models\\User	77	Personal Access Token	d173cb36fa4b3edfbf15d9bbce7b06931652e1a55aab1dc94812db1b0cb377ed	["*"]	\N	\N	2026-04-27 10:52:20	2026-04-27 10:52:20
228	App\\Models\\User	78	Personal Access Token	da3adefa8c6c5d83271c065df9c7a08535a8f8e53e75de4ad0cf220eb78ed160	["*"]	\N	\N	2026-04-27 11:27:23	2026-04-27 11:27:23
229	App\\Models\\User	78	Personal Access Token	b8817e7519097e010fd891edd4fc3f8623350aa25a56f0c7398fddcaa5b356f3	["*"]	\N	\N	2026-04-27 11:33:05	2026-04-27 11:33:05
230	App\\Models\\User	77	Personal Access Token	1b583c17759c7042b835e8049dff28f9c42abeaa004f091fb3d13e28521c97d0	["*"]	\N	\N	2026-04-27 11:33:37	2026-04-27 11:33:37
231	App\\Models\\User	77	Personal Access Token	ba1bec4e456a019d94ebb1a52752193a92f15daa20d9ba5cdaa2a4afd40d2576	["*"]	\N	\N	2026-04-27 11:55:23	2026-04-27 11:55:23
232	App\\Models\\User	78	Personal Access Token	eb69b83fc7d6ef3cf0cc5b384bcaa4f55fe3cd86c6e2bfbb662dc8fea04c5202	["*"]	\N	\N	2026-04-27 12:03:38	2026-04-27 12:03:38
233	App\\Models\\User	78	Personal Access Token	bea8e879b2921a8d693073736e53fed7b9308cc8fd61ceb7fecd624398dbaf52	["*"]	\N	\N	2026-04-27 12:24:10	2026-04-27 12:24:10
234	App\\Models\\User	4	Personal Access Token	efe93d999f6535a66abc2eeacbf319621970067886c2d7d0149ba6ea2d3696d9	["*"]	\N	\N	2026-04-28 09:13:19	2026-04-28 09:13:19
235	App\\Models\\User	77	Personal Access Token	f05395f4994ad539bfcaa7c45f46101a7f941eee83eb6656c0170bfbab99e449	["*"]	\N	\N	2026-04-28 18:27:38	2026-04-28 18:27:38
236	App\\Models\\User	5	Personal Access Token	9767e3fab1923a1731b2b8a0ea72992e051ecbef6ce9e9fe48b614c81541af7b	["*"]	\N	\N	2026-04-29 08:19:22	2026-04-29 08:19:22
237	App\\Models\\User	78	Personal Access Token	04a9ab9f9957dc75e0602397424b151cfb5735bd5fd8cb05efc4b173008223a9	["*"]	\N	\N	2026-04-29 12:12:12	2026-04-29 12:12:12
238	App\\Models\\User	5	Personal Access Token	18db5096675fe6b1f6ae7e167f4b4d4b400a0f0142306cbb47afb04f2270da66	["*"]	\N	\N	2026-04-29 12:42:26	2026-04-29 12:42:26
239	App\\Models\\User	77	Personal Access Token	36821fef305dd86ea5350bf9fba19d36f75c58484d6cf48ce98a42a700e4eba8	["*"]	\N	\N	2026-04-29 12:45:26	2026-04-29 12:45:26
240	App\\Models\\User	4	Personal Access Token	e97f63c20d217626fb5013d52f44b0862f31f4391146639192892d24dda47465	["*"]	\N	\N	2026-04-29 13:03:39	2026-04-29 13:03:39
241	App\\Models\\User	4	Personal Access Token	1d78ca3e57e2cdfd48d315facb526600e6a4cbd1d52d4d749d03ec6875265c04	["*"]	\N	\N	2026-04-29 13:49:10	2026-04-29 13:49:10
242	App\\Models\\User	77	Personal Access Token	45bce897608083dd7cb7c84d962bc82999afddda3d548a08166da02cb6ac6d2d	["*"]	\N	\N	2026-04-29 15:20:09	2026-04-29 15:20:09
243	App\\Models\\User	80	Personal Access Token	0305de52bb99ccdf0bf70f842f9f0ca0e7b0ed511ea5bc6dcbb3b5a1d59f72f1	["*"]	\N	\N	2026-04-30 10:34:44	2026-04-30 10:34:44
244	App\\Models\\User	66	Personal Access Token	43a19d5562db904b2ddcfc1692e339d7e3fd12e7823a69edd135e7684caef81c	["*"]	\N	\N	2026-04-30 10:37:17	2026-04-30 10:37:17
245	App\\Models\\User	82	Personal Access Token	95cfde08e2a4c8785bbc43b031969b3eac9f0f4a61ff2130cd5554b5a338bd8c	["*"]	\N	\N	2026-04-30 10:56:51	2026-04-30 10:56:51
246	App\\Models\\User	5	Personal Access Token	2909e2b4909fa5fe8fe34676e63e73e9a4ac06bead51c68fa14ac761412e3ade	["*"]	\N	\N	2026-04-30 11:06:47	2026-04-30 11:06:47
247	App\\Models\\User	4	Personal Access Token	c8d2d085635d737e9c27d9ba2e1ee198f6b7da3c8b686756d9691f6f7c2a75f1	["*"]	\N	\N	2026-04-30 18:46:17	2026-04-30 18:46:17
248	App\\Models\\User	66	Personal Access Token	9acae206dbf8ef934e23d1d09fdda66127e0a82a3e283f6c95d508580213acb2	["*"]	\N	\N	2026-05-01 09:44:55	2026-05-01 09:44:55
249	App\\Models\\User	77	Personal Access Token	e851991ef7546d1e24edef8dbcf3b9038f49ef24528eef9515a185079eed4cc0	["*"]	\N	\N	2026-05-01 17:51:59	2026-05-01 17:51:59
250	App\\Models\\User	5	Personal Access Token	bd510790711a2272eacfc12244862e3b1c39c95f4ad13fa7dc7fb9f5c392290e	["*"]	\N	\N	2026-05-01 18:03:46	2026-05-01 18:03:46
251	App\\Models\\User	4	Personal Access Token	a1a266f20ec7dd0996ed293ef3494f08cc09a535872278434dba2187c3b56164	["*"]	\N	\N	2026-05-02 04:33:38	2026-05-02 04:33:38
252	App\\Models\\User	77	Personal Access Token	f108c98461a2f4e80a9d494ded0d0236c3507cb29cdafea0185542dc95a3578c	["*"]	\N	\N	2026-05-02 05:46:10	2026-05-02 05:46:10
253	App\\Models\\User	77	Personal Access Token	0e3f1c57b3043bac9b30ea48f4e3c6c52faa72214782148048b1a4f546de701e	["*"]	\N	\N	2026-05-02 05:48:52	2026-05-02 05:48:52
254	App\\Models\\User	4	Personal Access Token	ab1b8042a6321d56be81dc7f08c9d27e149957fcbc18697e55cddff71c37b3e3	["*"]	\N	\N	2026-05-02 05:56:40	2026-05-02 05:56:40
255	App\\Models\\User	78	Personal Access Token	a77d9cc6215ec255e48790985b6d667835b157748dfcd0bf3a73919aeffed30a	["*"]	\N	\N	2026-05-02 05:56:41	2026-05-02 05:56:41
256	App\\Models\\User	4	Personal Access Token	e03468a1ccb43b1a754d6d8eae2dae1b7dcf5ea22798dcd8fcb69c616a64f800	["*"]	\N	\N	2026-05-02 06:21:19	2026-05-02 06:21:19
257	App\\Models\\User	84	Personal Access Token	071e021758cc1536da0e82e3a2b62f8997f2fab9a29dcc5ac76d2809114c3610	["*"]	\N	\N	2026-05-02 06:22:08	2026-05-02 06:22:08
258	App\\Models\\User	4	Personal Access Token	f49f686ffe04d85e0298dd7fdebd7c48f3d63f265d232ec6860360965f0c8527	["*"]	\N	\N	2026-05-02 06:58:11	2026-05-02 06:58:11
259	App\\Models\\User	4	Personal Access Token	e42343896db34f67425b6029822ec28ef6b47898ef0faf708fa9be89657fce35	["*"]	\N	\N	2026-05-02 07:04:34	2026-05-02 07:04:34
260	App\\Models\\User	4	Personal Access Token	83d7656aa1c027cde7f95163356176d1fa14caf0d4f1e17652f0d2f31450f5df	["*"]	\N	\N	2026-05-02 07:11:19	2026-05-02 07:11:19
261	App\\Models\\User	4	Personal Access Token	c70412878f1e2d84e6c958ad49db6f273b189f511119994dc34cbe5dc462412a	["*"]	\N	\N	2026-05-02 07:22:12	2026-05-02 07:22:12
262	App\\Models\\User	4	Personal Access Token	952f042a7484c028cbd2097b6179e799d593f806cb6c5e855436c29ec1653344	["*"]	\N	\N	2026-05-02 07:23:37	2026-05-02 07:23:37
263	App\\Models\\User	5	Personal Access Token	6439a2be36b761f11430d9b09f29ece01b7ab52eda24db974ec95d38437a2459	["*"]	\N	\N	2026-05-02 07:31:49	2026-05-02 07:31:49
264	App\\Models\\User	78	Personal Access Token	c598d683fca251971999a694510602e9b348bfcc1262763c269bd95896ed16c5	["*"]	\N	\N	2026-05-02 07:37:24	2026-05-02 07:37:24
265	App\\Models\\User	77	Personal Access Token	d90ad957bd40bc43dba731f51ecbef59857299f34bfe99d4d1a214636d77b7fc	["*"]	\N	\N	2026-05-02 07:50:41	2026-05-02 07:50:41
266	App\\Models\\User	67	Personal Access Token	4c55228f7b828e2e00426417c913e9c338924258b8d97897c8fdf1b6e68ef9ac	["*"]	\N	\N	2026-05-02 08:30:08	2026-05-02 08:30:08
267	App\\Models\\User	57	Personal Access Token	8016116773744dd86fdbf23779dc109a5b3fd908e8ce72474c69c883026f7b6b	["*"]	\N	\N	2026-05-02 08:32:08	2026-05-02 08:32:08
268	App\\Models\\User	57	Personal Access Token	f428aad85e021d9e0b136bf94be8838cfb50cd913ea45aeb1565676e4d6e0717	["*"]	\N	\N	2026-05-02 08:36:23	2026-05-02 08:36:23
269	App\\Models\\User	57	Personal Access Token	9f254a3c7663db3b79959070db5fd1ad69a2d66cc399e6efd6a822ada624ffd3	["*"]	\N	\N	2026-05-02 08:44:55	2026-05-02 08:44:55
270	App\\Models\\User	85	Personal Access Token	3b1c7520f15275e22befd1ee68556048eace61dca14f8737fbdeb473dc261f0a	["*"]	\N	\N	2026-05-02 08:46:58	2026-05-02 08:46:58
271	App\\Models\\User	77	Personal Access Token	8c26b8a943a2518a9472cd55eee686067fe66fd74668668275c005cbe5a99054	["*"]	\N	\N	2026-05-02 08:48:55	2026-05-02 08:48:55
272	App\\Models\\User	57	Personal Access Token	9cc1035424e5c51ce8d6f546751a05bbce28a459e22e122e5811303a389f3207	["*"]	\N	\N	2026-05-02 08:49:36	2026-05-02 08:49:36
273	App\\Models\\User	77	Personal Access Token	a26107a6f50c87edd1f0822b65ec0dc926abcaf84e0e08ab9389ed0f1b72358f	["*"]	\N	\N	2026-05-02 08:56:04	2026-05-02 08:56:04
274	App\\Models\\User	78	Personal Access Token	f676c9810d0c14f45c6f3ad93eb5bd6ef0c7d25f3de8a0e7257adfd49fc5be8c	["*"]	\N	\N	2026-05-02 09:03:49	2026-05-02 09:03:49
275	App\\Models\\User	77	Personal Access Token	6be30c7bd8831c0ccb6bcc9b639a84f33994a33c6e67dad14d661504e6f6b66a	["*"]	\N	\N	2026-05-02 09:50:17	2026-05-02 09:50:17
276	App\\Models\\User	66	Personal Access Token	c590837cbb20911878dfcf18653c02e644f890c27f65411b38baab3cfa046980	["*"]	\N	\N	2026-05-02 10:09:38	2026-05-02 10:09:38
277	App\\Models\\User	77	Personal Access Token	caac67961d99086473996fc932f7ac4470e58b7c63880bb7c49c93ec1ab6ed96	["*"]	\N	\N	2026-05-02 10:23:13	2026-05-02 10:23:13
278	App\\Models\\User	78	Personal Access Token	47f5c54862acbe817d9a170ae2f080100a2dd1acde8591aeaa0fe14e32d17fde	["*"]	\N	\N	2026-05-02 10:28:56	2026-05-02 10:28:56
279	App\\Models\\User	70	Personal Access Token	774822c8e825e29391d078b1edf27d973c282a4b1b043faf15c72700a6858ab0	["*"]	\N	\N	2026-05-02 10:29:42	2026-05-02 10:29:42
280	App\\Models\\User	77	Personal Access Token	67a66af6763af096fd9b61c78a7458012d093bd45418d86c606a5b083e9231ba	["*"]	\N	\N	2026-05-02 10:30:32	2026-05-02 10:30:32
281	App\\Models\\User	77	Personal Access Token	556b8ddb798489feb132dc4e5437619ca4fa660c051ad9b4bb9d8058a46e528a	["*"]	\N	\N	2026-05-02 10:33:23	2026-05-02 10:33:23
282	App\\Models\\User	77	Personal Access Token	e43458ad93a5636bebd27c2a0c0be2373474dd59110b4910f27b453f59c87a2b	["*"]	\N	\N	2026-05-02 10:45:26	2026-05-02 10:45:26
283	App\\Models\\User	4	Personal Access Token	3fe8bbf5f0b9ef51110333ff0e93a01518ecf5e452d2f5a30d702d5de328fd19	["*"]	\N	\N	2026-05-02 10:51:44	2026-05-02 10:51:44
284	App\\Models\\User	4	Personal Access Token	527a81120416c5a347a80f5b704c7fd058d4294e79daa863b60ea014c731e16f	["*"]	\N	\N	2026-05-02 10:52:10	2026-05-02 10:52:10
285	App\\Models\\User	66	Personal Access Token	62ed89c87defd7bfc5f826ef8372b920a1711995425f12aca0851bb469a6bc26	["*"]	\N	\N	2026-05-02 10:52:51	2026-05-02 10:52:51
286	App\\Models\\User	85	Personal Access Token	93ae541bce2c0958e340c47c9b828516b4e7b222ce03bd6846b286685d3c3411	["*"]	\N	\N	2026-05-02 10:56:04	2026-05-02 10:56:04
287	App\\Models\\User	78	Personal Access Token	545423f3fa3f7dedb14aa13191826786e4b74005abead656612c3911beb184fb	["*"]	\N	\N	2026-05-02 11:05:05	2026-05-02 11:05:05
288	App\\Models\\User	4	Personal Access Token	46a3c03756ae4666bd56bf605868013dd17e9222a60f1d6f197a1d0414780e5c	["*"]	\N	\N	2026-05-02 11:05:16	2026-05-02 11:05:16
289	App\\Models\\User	5	Personal Access Token	f5b85d32e6540e409ca6cf0cedfa59147f1382415afc2cbe3d7837aefa25feac	["*"]	\N	\N	2026-05-02 11:33:58	2026-05-02 11:33:58
290	App\\Models\\User	78	Personal Access Token	7e89e5dec6427abbe31e72b2935f3fbe1d7703c753f939c2b9686afe39ca4e29	["*"]	\N	\N	2026-05-02 11:37:22	2026-05-02 11:37:22
291	App\\Models\\User	4	Personal Access Token	cf8d078c9ea3a7bbc7c3d8f5ae7dbbf97621bf1841d506314e41f33c26ba3bde	["*"]	\N	\N	2026-05-02 12:39:57	2026-05-02 12:39:57
292	App\\Models\\User	4	Personal Access Token	77f23de8fe530c612d564e89c16e59a2aefb121dbc10650cfadc60847eafddb0	["*"]	\N	\N	2026-05-02 12:52:20	2026-05-02 12:52:20
293	App\\Models\\User	5	Personal Access Token	d26d057014d00b07bac6b9b4873d23d4cdfc122b69b6697edf0475861e35eb09	["*"]	\N	\N	2026-05-02 13:03:11	2026-05-02 13:03:11
294	App\\Models\\User	85	Personal Access Token	4db88d9fc04b0490f338d785a2b041ca9d4dffae7590502b6874b48a89397d42	["*"]	\N	\N	2026-05-02 13:05:46	2026-05-02 13:05:46
295	App\\Models\\User	4	Personal Access Token	1d4aef58afbf2224c9c31711ffa723e3706f08a142ffd2eb9075b2839830d66b	["*"]	\N	\N	2026-05-02 13:09:14	2026-05-02 13:09:14
296	App\\Models\\User	85	Personal Access Token	75215fa7c79ee8bb43061de44c86fdf308b38e2370dbbecbb8e6e45ba00884bb	["*"]	\N	\N	2026-05-02 14:12:19	2026-05-02 14:12:19
297	App\\Models\\User	4	Personal Access Token	1f8130a53b983ba59bdd008870c13321d929ce00773eaea3be95da6ff264c193	["*"]	\N	\N	2026-05-02 14:26:47	2026-05-02 14:26:47
298	App\\Models\\User	4	Personal Access Token	36b1a4d9ed392c0301bb69ed493e06aee8cafb58a09186661caf56b0ac128204	["*"]	\N	\N	2026-05-02 14:30:55	2026-05-02 14:30:55
299	App\\Models\\User	85	Personal Access Token	bca4f6c5e25fef23b2888eecfa2a2446f2a7adab21ef2a5740ce82312540b5c4	["*"]	\N	\N	2026-05-02 14:35:36	2026-05-02 14:35:36
300	App\\Models\\User	4	Personal Access Token	0732a66e1715c77940dc86bf41f69a376949b523ecda0fd3d8fc2f868ff8ef7f	["*"]	\N	\N	2026-05-02 14:36:48	2026-05-02 14:36:48
301	App\\Models\\User	85	Personal Access Token	1c9fa8d036de01d5f3e197aaef20282d6c2cb6a51e810fc8cff0042fdf422341	["*"]	\N	\N	2026-05-02 14:37:39	2026-05-02 14:37:39
302	App\\Models\\User	4	Personal Access Token	0d24fde1e5452b1dbcd6d43ca301a693b1a08bfc0df75800a212f5ddbd998126	["*"]	\N	\N	2026-05-02 14:42:30	2026-05-02 14:42:30
303	App\\Models\\User	85	Personal Access Token	3f872a5fb1efdbbf67ad5b6675c472dacc58be9df14a5d8d9b57ce5249e0fcf3	["*"]	\N	\N	2026-05-02 15:16:02	2026-05-02 15:16:02
304	App\\Models\\User	86	Personal Access Token	d8ebfc5ad260f053e2ccdfc7f97e60022de17518f87f9c19f69ceb357b6bba3d	["*"]	\N	\N	2026-05-02 15:25:17	2026-05-02 15:25:17
305	App\\Models\\User	66	Personal Access Token	36073fee79fa59dff327e1abdeb6aead37f2d007c1ccb56b0666e8e1a38d31ca	["*"]	\N	\N	2026-05-02 15:32:28	2026-05-02 15:32:28
306	App\\Models\\User	4	Personal Access Token	608c7436519eb907db1c1baa83c1833db61c6967ba5fff9c339b68b51c27da70	["*"]	\N	\N	2026-05-02 15:50:46	2026-05-02 15:50:46
307	App\\Models\\User	85	Personal Access Token	2e03b7f9bbef89483bb6506c2f878b65b80ff48cb67e6026bf4f3f05edb1c1c7	["*"]	\N	\N	2026-05-02 15:54:02	2026-05-02 15:54:02
308	App\\Models\\User	78	Personal Access Token	276eed2506c4310c08fa2121447cb27124b7fb8067c2626b151b2b69489e482a	["*"]	\N	\N	2026-05-02 16:03:26	2026-05-02 16:03:26
309	App\\Models\\User	4	Personal Access Token	0bb8925f3e011e7674c1c08f044e284d74e8f4462bc986bfe6d54bcdeb40b76c	["*"]	\N	\N	2026-05-02 16:06:28	2026-05-02 16:06:28
310	App\\Models\\User	85	Personal Access Token	fa5914e7fc0a05c0801ce748656e29364a449fb43f2c2ceb53d1346ecaa9b1da	["*"]	\N	\N	2026-05-02 16:24:07	2026-05-02 16:24:07
311	App\\Models\\User	66	Personal Access Token	ef37bd148462da41009f3c728cd971c11a138b9e8dce02ae0983748b6e1e889a	["*"]	\N	\N	2026-05-02 17:29:03	2026-05-02 17:29:03
312	App\\Models\\User	4	Personal Access Token	86e795e0e505855a87fcb4fb5ab54c7bb26939934d39913a5635aa0ce96b41fe	["*"]	\N	\N	2026-05-03 05:25:46	2026-05-03 05:25:46
313	App\\Models\\User	66	Personal Access Token	5032f695263b559387fd1978008cf0bb3ee73c5d966292109b53c47a5d71a1e9	["*"]	\N	\N	2026-05-03 06:08:07	2026-05-03 06:08:07
314	App\\Models\\User	85	Personal Access Token	be4149055b9621b777fc00dda18a3211b999035a49555cfd17198212f74e4ce7	["*"]	\N	\N	2026-05-03 07:47:25	2026-05-03 07:47:25
315	App\\Models\\User	85	Personal Access Token	da0a6dc173448c39dcee567bf5804ab477cc8aa6b14e94b9caf641d4263ad309	["*"]	\N	\N	2026-05-03 08:13:46	2026-05-03 08:13:46
316	App\\Models\\User	4	Personal Access Token	26ec78b974121b7748053802ccb336deb27b8056e14f8dd98911ec9753278278	["*"]	\N	\N	2026-05-03 08:31:56	2026-05-03 08:31:56
317	App\\Models\\User	85	Personal Access Token	21953073da2bdbb2faa32fc0cda10d5f6f78652f8ff5f012c3cee96a8d7584df	["*"]	\N	\N	2026-05-03 08:34:28	2026-05-03 08:34:28
318	App\\Models\\User	84	Personal Access Token	2bfef86dd6981de5547dda1867fc94762341993713de75519499b6e81b4895eb	["*"]	\N	\N	2026-05-03 09:08:19	2026-05-03 09:08:19
319	App\\Models\\User	84	Personal Access Token	c809a67aed9d7053c2acc6605f8f812122fed7100b8b4d0e29bee84514881f99	["*"]	\N	\N	2026-05-03 09:10:11	2026-05-03 09:10:11
320	App\\Models\\User	4	Personal Access Token	71166a699001dd72203f7aaf9500450d623a0fd08d8309a5b6b2d5967801f397	["*"]	\N	\N	2026-05-03 09:53:00	2026-05-03 09:53:00
321	App\\Models\\User	4	Personal Access Token	e17df0582f6ce6012c7ed1f6f10dba1576984379bc5b024ff97b572e4b5dd5aa	["*"]	\N	\N	2026-05-03 13:22:06	2026-05-03 13:22:06
322	App\\Models\\User	4	Personal Access Token	39877b6cd1bb385689d4e126bdca2bda79cb19bf80a5be7bfc66ac7650d9a395	["*"]	\N	\N	2026-05-03 13:28:16	2026-05-03 13:28:16
323	App\\Models\\User	4	Personal Access Token	128bd55ad6ba52f04e16e7852e1419efc6cec05a4f69dd1dd0210d4da9d01d90	["*"]	\N	\N	2026-05-03 13:30:36	2026-05-03 13:30:36
324	App\\Models\\User	4	Personal Access Token	6b148bfb29c8ebb01c5e7968d09d7ed938c71fa7e36a2d13008ab43649a87834	["*"]	\N	\N	2026-05-03 13:33:26	2026-05-03 13:33:26
325	App\\Models\\User	84	Personal Access Token	2939de09a5afed1e4cb0f91cabe6c1129e91c2386fe3b9832eb19cf4c9ad8861	["*"]	\N	\N	2026-05-03 13:38:10	2026-05-03 13:38:10
326	App\\Models\\User	4	Personal Access Token	e606dec46f0eb941030ad9038c1b631ff042573b12e19d3e535c03493582cc60	["*"]	\N	\N	2026-05-03 13:43:02	2026-05-03 13:43:02
327	App\\Models\\User	85	Personal Access Token	fff880ea540a7873ce8a76bd910677462a54ae24b11084881c63e1ac32cc084b	["*"]	\N	\N	2026-05-03 13:46:29	2026-05-03 13:46:29
328	App\\Models\\User	4	Personal Access Token	f42fd10d9ec97bb8ea019223cce872e61430d36ce8e22e36402720bd3eee4569	["*"]	\N	\N	2026-05-03 13:47:37	2026-05-03 13:47:37
329	App\\Models\\User	4	Personal Access Token	e274d40e31432818bc111fc0e96d0741a304664ce0be05a91be85259b471aad9	["*"]	\N	\N	2026-05-03 13:52:52	2026-05-03 13:52:52
330	App\\Models\\User	85	Personal Access Token	b36862864758a930351a6673ade702a1727deb3b1fcf16ce8e1f5e289dc8be69	["*"]	\N	\N	2026-05-03 13:56:12	2026-05-03 13:56:12
331	App\\Models\\User	4	Personal Access Token	6ee3c4422e8645b8acaed7a6bc28ec4c51c4d60916a3c11a4a67a3c5657ffce3	["*"]	\N	\N	2026-05-03 13:57:01	2026-05-03 13:57:01
332	App\\Models\\User	85	Personal Access Token	38f5e9205b6e0b62f639aadc047a3f96fb8b36d4090655cfcddba7e65fa383ac	["*"]	\N	\N	2026-05-03 13:59:52	2026-05-03 13:59:52
333	App\\Models\\User	87	Personal Access Token	18e4574e66b26022ab4309f4ee73b05addfc6a772dd0d8c26cc286e993bffc3b	["*"]	\N	\N	2026-05-03 14:19:07	2026-05-03 14:19:07
334	App\\Models\\User	4	Personal Access Token	990433f782a17c2f9af30b8bf9355ee27fa1242edebd7b83a1a9190f253cd9f1	["*"]	\N	\N	2026-05-03 14:20:05	2026-05-03 14:20:05
335	App\\Models\\User	4	Personal Access Token	7fbb769be1ec3eb45304606eeba9e160d53b801346eb9d46c086ce842cecdc28	["*"]	\N	\N	2026-05-03 14:22:58	2026-05-03 14:22:58
336	App\\Models\\User	66	Personal Access Token	17093564fb816693214046cdee57e721fb1dc57916feb597252c01abf5ab9ef8	["*"]	\N	\N	2026-05-03 14:43:56	2026-05-03 14:43:56
337	App\\Models\\User	85	Personal Access Token	e1164562120f10a308c138e0b5097e25fd5a126bd0e90f1a112f669d7d014aef	["*"]	\N	\N	2026-05-03 15:32:15	2026-05-03 15:32:15
338	App\\Models\\User	66	Personal Access Token	0696c9b92e0eda3c21ab372e1fcc2cfd70c63324ec23eac39bd6fa896ade5470	["*"]	\N	\N	2026-05-03 17:13:16	2026-05-03 17:13:16
339	App\\Models\\User	4	Personal Access Token	a8631e1d512f9add895e22c424c1d61b79648808d8ba7b81b0f9c73ec52ab13d	["*"]	\N	\N	2026-05-03 19:33:48	2026-05-03 19:33:48
340	App\\Models\\User	66	Personal Access Token	1f03189992552311cc6b724f85212f31701a4380d32c5bd0e4df1c7f7a0fb2a3	["*"]	\N	\N	2026-05-04 04:01:08	2026-05-04 04:01:08
341	App\\Models\\User	84	Personal Access Token	425c9aae35f30f01931182f1a66dcd38e5d7abc3d25618f7e78caef2030bda3e	["*"]	\N	\N	2026-05-04 04:15:21	2026-05-04 04:15:21
342	App\\Models\\User	87	Personal Access Token	8aa5d2d36c0eec99e1ae4b831cfd35b197456208ee74b5265f149bde41fa4d43	["*"]	\N	\N	2026-05-04 06:09:33	2026-05-04 06:09:33
343	App\\Models\\User	84	Personal Access Token	39ee725e8ea5441c312ee9a9a6e6a4112a3e3d87c87bc2289d335355f046affa	["*"]	\N	\N	2026-05-04 06:11:19	2026-05-04 06:11:19
344	App\\Models\\User	4	Personal Access Token	2e5cbb1dc921e1a385176e29e3ec33e543a7dfff3a0bdd44a7c871e985c8d7b7	["*"]	\N	\N	2026-05-04 06:52:25	2026-05-04 06:52:25
345	App\\Models\\User	66	Personal Access Token	8056fadc1d6a7339019aca58c2c9a029900c6a1f3b58ad09e96284cc610256cb	["*"]	\N	\N	2026-05-04 11:17:56	2026-05-04 11:17:56
346	App\\Models\\User	84	Personal Access Token	f9aab4a83883dc9209cad7a901fb019308d915f7ad6c2d0ae700a903beb11269	["*"]	\N	\N	2026-05-04 11:38:49	2026-05-04 11:38:49
347	App\\Models\\User	90	Personal Access Token	8585a9f35f00a38e28ec1b4039b8e807c3426a70708580c3aa69450619be617a	["*"]	\N	\N	2026-05-04 11:41:49	2026-05-04 11:41:49
348	App\\Models\\User	4	Personal Access Token	278ac5276dcceb01c9840a88982f8411dfa68b704fca733365ed20ec0d5de40d	["*"]	\N	\N	2026-05-04 12:02:36	2026-05-04 12:02:36
349	App\\Models\\User	91	Personal Access Token	5d62be48438a46fcf7bcdb98ea299653a07cb874454fbfae04f209b6d2ddd94b	["*"]	\N	\N	2026-05-04 12:27:47	2026-05-04 12:27:47
350	App\\Models\\User	92	Personal Access Token	a97aff230c26bc48722325e873f90bb0f0c2f3ae29c0dbdb39e161128afcbbad	["*"]	\N	\N	2026-05-04 12:30:17	2026-05-04 12:30:17
351	App\\Models\\User	91	Personal Access Token	1314478db721bf167441390ff055065c089dc598f4704d64171ea1427e01533d	["*"]	\N	\N	2026-05-04 12:31:03	2026-05-04 12:31:03
352	App\\Models\\User	90	Personal Access Token	b38382521b9699acbdac192c560ea26d10143d5d4793bb8080562341687b5ad6	["*"]	\N	\N	2026-05-04 12:43:16	2026-05-04 12:43:16
353	App\\Models\\User	66	Personal Access Token	2723d34b6245dd323ddef82cbefd6beacc31e94165a8b67fd21e73c2fd5fdfd7	["*"]	\N	\N	2026-05-04 13:00:18	2026-05-04 13:00:18
354	App\\Models\\User	66	Personal Access Token	f5cf66abdaf88457aedbac80959adfb6236f451303000aff71d04108d7929cd1	["*"]	\N	\N	2026-05-04 13:34:08	2026-05-04 13:34:08
355	App\\Models\\User	93	Personal Access Token	ff6f519db9193531fb4a5045d32035e6293702549a2d1abed65e761ae99b9e04	["*"]	\N	\N	2026-05-04 19:36:19	2026-05-04 19:36:19
356	App\\Models\\User	4	Personal Access Token	ac255c4650f704f99f415d2460470235f0085b68f782bde843401254f60cc1ea	["*"]	\N	\N	2026-05-06 13:16:32	2026-05-06 13:16:32
357	App\\Models\\User	90	Personal Access Token	7a2098ae7e58175a2c2bcce88a675e063852b01c7d097b2c8a1cfbc804a8ac6f	["*"]	\N	\N	2026-05-06 16:07:11	2026-05-06 16:07:11
358	App\\Models\\User	4	Personal Access Token	8e59fce9e59d8c8d460b578579712d89fd214442e557c884b766e1f9da474740	["*"]	\N	\N	2026-05-06 16:08:39	2026-05-06 16:08:39
359	App\\Models\\User	90	Personal Access Token	1a9b14029c9b8846ec4272d0d2c1e49d67a37d1739c65a768f04ee7d95492854	["*"]	\N	\N	2026-05-06 16:23:25	2026-05-06 16:23:25
360	App\\Models\\User	4	Personal Access Token	33bc51ae65abf04fa3d62a307840fc6e832659aeb64a7570eaa73ee9d744b6f9	["*"]	\N	\N	2026-05-06 20:34:54	2026-05-06 20:34:54
361	App\\Models\\User	4	Personal Access Token	332a1087b4fdcf08b4c2e74096bb4d31bc3a67c5eade1229035d131ea3487231	["*"]	\N	\N	2026-05-06 21:05:55	2026-05-06 21:05:55
362	App\\Models\\User	4	Personal Access Token	53b0299bb2e6a67558df988405c2bc26ef4bb1128191b9a5ec82e6a02d2b69a4	["*"]	\N	\N	2026-05-08 10:23:22	2026-05-08 10:23:22
363	App\\Models\\User	85	Personal Access Token	f993e43c915ab1e2360cae7e3504e805819723323c50a84f336c449e78b27bd0	["*"]	\N	\N	2026-05-08 10:34:24	2026-05-08 10:34:24
364	App\\Models\\User	4	Personal Access Token	0f5d28bd3fa6eed9909708b1e210cedf065a88b1b5393cb4b809afd5431c468e	["*"]	\N	\N	2026-05-08 10:40:19	2026-05-08 10:40:19
365	App\\Models\\User	4	Personal Access Token	3206f51db6d1e1c4fab07fd20da3910bc904c9b60c4e606713365ed7eadb686e	["*"]	\N	\N	2026-05-08 10:45:11	2026-05-08 10:45:11
\.


--
-- Data for Name: public_notifications; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.public_notifications (id, title, type, image, description, company_ids, user_ids, created_at, updated_at, deleted_at) FROM stdin;
1	vvv	general	1777790961_kf3.jpg	khfhkfkhfkhf	[]	["66"]	2026-05-03 06:49:21	2026-05-03 06:49:21	\N
2	Test	general	1777808927_ChatGPTImageApr27202611_52_32PM1.png	Test Description	[]	["85"]	2026-05-03 11:48:47	2026-05-03 11:48:47	\N
3	Test 2	general	\N	Test 2 Description	[]	["85"]	2026-05-03 12:05:52	2026-05-03 12:05:52	\N
4	Want to taste amazing KFC or Kentucky Fried Chicken	general	1777822899_kfc-1.jpg	Want to taste amazing KFC or Kentucky Fried Chicken even if you are a vegetarian? Then, you might get lucky soon to enjoy the”Vegetarian Fried Chicken.” Yes! you heard that right. According to a New York Times report,	[]	["85"]	2026-05-03 15:41:39	2026-05-03 15:41:39	\N
5	hi	general	1777823737_kf3.jpg	jkgh olhlih lhll  lhlhllklj	[]	["85"]	2026-05-03 15:55:37	2026-05-03 15:55:37	\N
6	New test	general	1777823858_kfc.jpg	New test	[]	["85"]	2026-05-03 15:57:38	2026-05-03 15:57:38	\N
7	first	general	\N	first	[]	["85"]	2026-05-03 16:05:50	2026-05-03 16:05:50	\N
8	firt2	general	\N	firdt2	[]	[]	2026-05-03 16:06:41	2026-05-03 16:06:41	\N
9	hhjjjjj	general	\N	lknlkhlh hlkhn	[]	[]	2026-05-03 16:11:16	2026-05-03 16:11:16	\N
10	jjjjjjjj	general	\N	.kn.knkn;.nl;lj;	[]	["85"]	2026-05-03 16:11:57	2026-05-03 16:11:57	\N
11	bbb	general	\N	ggggg	[]	["66"]	2026-05-03 19:00:34	2026-05-03 19:00:34	\N
12	jjjjggggg	general	\N	hioh  hlhhhgg	[]	["66"]	2026-05-03 19:02:24	2026-05-03 19:02:24	\N
13	bnmn	general	\N	mvmbvkll	[]	["66"]	2026-05-03 19:05:25	2026-05-03 19:05:25	\N
14	nnmm	general	\N	nnlklk	[]	["66"]	2026-05-03 19:06:29	2026-05-03 19:06:29	\N
15	Ramadan Kareem	general	1777894025_Kentucky_Fried_Chicken_new_bowls.jpg	Ramadan KareemRamadan KareemRamadan KareemRamadan KareemRamadan KareemRamadan Kareem	[]	["66"]	2026-05-04 11:27:06	2026-05-04 11:27:06	\N
16	hi	general	1777899043_kfc.jpg	hi	[]	["75"]	2026-05-04 12:50:43	2026-05-04 12:50:43	\N
17	hjjjj	general	1777899135_KFC1.jpg	nhjjjj	[]	["90"]	2026-05-04 12:52:15	2026-05-04 12:52:15	\N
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
1	Admin	web	\N	\N
2	vendor	web	\N	\N
3	user	web	\N	\N
4	staff	web	2026-02-09 07:49:06	2026-02-09 07:49:06
\.


--
-- Data for Name: sessions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.sessions (id, user_id, ip_address, user_agent, payload, last_activity) FROM stdin;
SAzolRdHTcBatYpGBet5RcHOQuQJEI6djqhatVWM	\N	143.244.57.90	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/78.0.3904.108 Safari/537.36	YTozOntzOjY6Il90b2tlbiI7czo0MDoiOGxKUGxzbTlqcFFBS0x3VElEVzlwbG9hVG1GcVJHTzI2czNVZGpVeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9wcm9qZWN0Mi5keHRzZXJ2ZXIuY29tIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19	1778104410
FqjAOQbGQHL10q74IJeDHvUpGSxkEdJ8gDQK73KH	\N	165.22.224.134	Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36	YTozOntzOjY6Il90b2tlbiI7czo0MDoiYmtxQ0M2c3k5dTh6b1BVVGU1S0pRSWxtNGhIbHdQMlplWW1KWmZPdiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9wcm9qZWN0Mi5keHRzZXJ2ZXIuY29tIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19	1778142134
DOiNzpB2xHFGTCmVKCSQDdoVev3PDdscv6pqlGxd	\N	217.43.36.245	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVno1Q3dQSGFENkY1YnY1TU5QcUFiMlhRSmR5bnVxeDJFZm1UNWkwdSI7czo3OiJtZXNzYWdlIjtzOjMxOiJTZXNzaW9uIGV4cGlyZWQuIFBsZWFzZSBsb2cgaW4uIjtzOjY6Il9mbGFzaCI7YToyOntzOjM6Im5ldyI7YTowOnt9czozOiJvbGQiO2E6MTp7aTowO3M6NzoibWVzc2FnZSI7fX1zOjk6Il9wcmV2aW91cyI7YToyOntzOjM6InVybCI7czo1NDoiaHR0cHM6Ly9wcm9qZWN0Mi5keHRzZXJ2ZXIuY29tL3B1YmxpYy9hZG1pbi9jYXRlZ29yaWVzIjtzOjU6InJvdXRlIjtzOjE2OiJhZG1pbi5jYXRlZ29yaWVzIjt9fQ==	1778151742
I24XUBvPiJydrlT4cqxTtskIJS7uJ4reLVybxPvq	\N	35.252.204.3	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/78.0.3904.108 Safari/537.36	YTozOntzOjY6Il90b2tlbiI7czo0MDoidjRLUTVwRnZSUFNGRzJpTVJpWnEzMjBpNFl0VlFmaUdFY3JZSWVTVSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9wcm9qZWN0Mi5keHRzZXJ2ZXIuY29tIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19	1778223643
yGS9aZvRkq2u6jDjZ5WRULKc53tpggSM7oN7zJvo	\N	52.112.49.156	Mozilla/5.0 (Windows NT 6.1; WOW64) SkypeUriPreview Preview/0.5 skype-url-preview@microsoft.com	YTozOntzOjY6Il90b2tlbiI7czo0MDoiS2dRckVlMEljbjczeHg5b0k4aEF2MGVaSVZCYm5OTHdUNEY0dG4xaSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==	1778234373
wjklC5tXvHy7fLeZvavpEab9jWWQvdwHBJRaOGQi	1	66.102.122.184	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	YTo0OntzOjY6Il90b2tlbiI7czo0MDoiVHdvVlE1NzE3ZmE0Q0dqQzZZMnFmQ0RqMzBZdVhHcnRMYUk4aWMwbyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NTM6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4vY3VzdG9tZXJzIjtzOjU6InJvdXRlIjtzOjE1OiJhZG1pbi5jdXN0b21lcnMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=	1778236445
G9Fu6tMb2CmVe4ep47tDO71dZYZ8l3E6DBATHMGb	\N	165.22.224.134	Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36	YTozOntzOjY6Il90b2tlbiI7czo0MDoiWm0weHc3anUzNjI4N0RWNGg1RnppdUVGd2trSmR1TURwZGZQUndsSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==	1778142136
jGDvTTGSP3egtJLvw42ZVnFEXE4ZKeuvh8YedjTB	\N	87.236.176.215	Mozilla/5.0 (compatible; InternetMeasurement/1.0; +https://internet-measurement.com/)	YTozOntzOjY6Il90b2tlbiI7czo0MDoiZzJtdGtpY3VGWXEzdnN3QWpjcmhoemNIU3dhazZmQmdWTzdyRFRmNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9wcm9qZWN0Mi5keHRzZXJ2ZXIuY29tIjtzOjU6InJvdXRlIjtOO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19	1778169045
kUHrMyv1pEJMiqRCyjASfPzJCRhiUpWC3yQZo0hI	\N	49.37.224.99	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	YTozOntzOjY6Il90b2tlbiI7czo0MDoibXdKYTcyZkV5bjVLOFpWOHVoTmhydTJ3QVFCTjk1aUlrT1hxd05ydCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==	1778234308
HlnT4koUHQdDSyV9Tzsgvef7xVRkAxmeYOW12SQ8	\N	52.112.49.104		YTozOntzOjY6Il90b2tlbiI7czo0MDoicVkzR2M2TnA5cUNUcnhBNGkwSkROSjR4UENac21CYldiV2VpZ2xSYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==	1778234373
AySN2W6q662FSUAp6yiX1Z2id4v0lA1dbcvEOjG4	\N	175.107.215.145	Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	YTozOntzOjY6Il90b2tlbiI7czo0MDoiajhwaVlaajJqYW9SZFdzbEFIU0xVMVNUazFhd3hpMW5IUzRKNGVQMSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==	1778236637
jptjMItgIBuv0JoQfMQMxdY5vPj4xtONjiFa9SxP	1	84.64.229.29	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36	YTo0OntzOjY6Il90b2tlbiI7czo0MDoiS1pBNWdsczlNbDNPSDZsbTBySzI0UndqcVUxRXFSa3JMYnYwTk40aCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4vZmFxcyI7czo1OiJyb3V0ZSI7czoxMDoiYWRtaW4uZmFxcyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==	1778101533
E64fKvX9VWhTdFl9uX9SEaJQ2M3Ma3hcJiCojcGY	1	157.51.241.213	Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36	YTo0OntzOjY6Il90b2tlbiI7czo0MDoiaEFYOXBBZzNxbDNYem5WeXR0WWNKekdkZGhPZVNHZmVRTFJueDY4MCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NjQ6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4vaG9tZV9zZWN0aW9ucy9lZGl0LzMiO3M6NToicm91dGUiO3M6MjQ6ImFkbWluLmhvbWVfc2VjdGlvbnMuZWRpdCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==	1778128018
0KJaCDIgQXgHRU7Qqw3UjNrH1VoR6X8RN5mkr2ox	\N	74.7.242.43	Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.3; +https://openai.com/gptbot)	YTozOntzOjY6Il90b2tlbiI7czo0MDoiQkQzbjZ5TDU3OThVMEdHbUxqU2l6eEI2SE1ERjRtck9wNkl2QmF2UiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbSI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==	1778172939
I9wIGEri0uzyHtKc46lMCutuIbDvwpJhsSIXDZE7	\N	52.112.49.156	Mozilla/5.0 (Windows NT 6.1; WOW64) SkypeUriPreview Preview/0.5 skype-url-preview@microsoft.com	YTozOntzOjY6Il90b2tlbiI7czo0MDoiSHRVbE5GRWNJRUFHQTVPcUtDV1libHQ5QnBXbk1tNENHUnRMc0ZiOSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHBzOi8vcHJvamVjdDIuZHh0c2VydmVyLmNvbS9wdWJsaWMvYWRtaW4iO3M6NToicm91dGUiO3M6MTE6ImFkbWluLmxvZ2luIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==	1778234373
\.


--
-- Data for Name: settings; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.settings (id, site_name, site_email, support_email, contact_number, address, operating_hours, facebook_link, instagram_link, linkedin_link, twitter_link, app_store_link, play_store_link, logo, favicon, created_at, updated_at) FROM stdin;
1	Indulge Pass	info@indulgepass.com	support@indulgepass.com	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	2026-02-05 10:13:56	2026-02-05 10:13:56
\.


--
-- Data for Name: temp_membership_purchases; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.temp_membership_purchases (id, membership_plan_id, price, total, user_id, company_id, note, status, created_by, updated_by, created_at, updated_at) FROM stdin;
2	1	19.00	19.00	12	0	\N	0	12	12	2026-02-04 12:04:06	2026-02-04 12:04:06
4	3	99.00	99.00	12	0	\N	0	12	12	2026-02-04 13:28:48	2026-02-04 13:28:48
6	2	49.00	49.00	11	0	\N	0	11	11	2026-02-04 18:39:44	2026-02-04 18:39:44
12	1	19.00	19.00	18	0	\N	0	18	18	2026-02-07 15:12:33	2026-02-07 15:12:33
13	1	19.00	19.00	18	0	\N	0	18	18	2026-02-07 15:12:39	2026-02-07 15:12:39
14	2	49.00	49.00	18	0	\N	0	18	18	2026-02-07 15:12:48	2026-02-07 15:12:48
15	1	19.00	19.00	18	0	\N	0	18	18	2026-02-07 15:12:55	2026-02-07 15:12:55
18	1	19.00	19.00	34	0	\N	0	34	34	2026-02-09 18:06:46	2026-02-09 18:06:46
19	1	19.00	19.00	34	0	\N	0	34	34	2026-02-09 18:06:50	2026-02-09 18:06:50
20	1	19.00	19.00	34	0	\N	0	34	34	2026-02-09 18:06:51	2026-02-09 18:06:51
21	1	19.00	19.00	34	0	\N	0	34	34	2026-02-09 18:06:54	2026-02-09 18:06:54
22	1	19.00	19.00	34	0	\N	0	34	34	2026-02-09 18:06:55	2026-02-09 18:06:55
23	3	99.00	99.00	34	0	\N	0	34	34	2026-02-09 18:07:10	2026-02-09 18:07:10
24	3	99.00	99.00	34	0	\N	0	34	34	2026-02-09 18:10:13	2026-02-09 18:10:13
25	3	99.00	99.00	15	0	\N	0	15	15	2026-02-10 08:18:13	2026-02-10 08:18:13
28	1	19.00	19.00	41	0	\N	0	41	41	2026-02-12 10:18:54	2026-02-12 10:18:54
32	1	19.00	19.00	8	0	\N	0	8	8	2026-02-12 19:39:28	2026-02-12 19:39:28
40	1	19.00	19.00	60	0	\N	0	60	60	2026-02-16 04:38:06	2026-02-16 04:38:06
41	1	19.00	19.00	60	0	\N	0	60	60	2026-02-16 06:36:42	2026-02-16 06:36:42
66	2	69.99	69.99	93	0	\N	0	93	93	2026-05-04 20:53:40	2026-05-04 20:53:40
\.


--
-- Data for Name: temp_users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.temp_users (id, username, email, password, otp_code, otp_expires_at, created_at, updated_at, name) FROM stdin;
3	test.101	+QsZ5Fhc9nJXe4GAdFsjkQ==	Hello@1985	111111	2026-02-03 12:25:42	2026-02-03 12:07:52	2026-02-03 12:15:42	test
4	test.102	D9ZIul7CzVoGunArEgBioA==	Hello@1985	111111	2026-02-03 12:38:00	2026-02-03 12:28:00	2026-02-03 12:28:00	tes
5	test.103	cBcLBczoNSRqdTPoHWqAnQ==	Hello@1985	1111	2026-02-03 12:46:02	2026-02-03 12:36:02	2026-02-03 12:36:02	test
6	test.104	tw9rLwV4XIJe1WAZOHwS8g==	Hello@1985	1111	2026-02-03 12:57:38	2026-02-03 12:47:38	2026-02-03 12:47:38	test
7	test.105	SXv/T9LbThp5zXaA2omklg==	Zain@777	111111	2026-02-03 13:03:34	2026-02-03 12:52:21	2026-02-03 12:53:34	test
8	test.106	vTseokn12T4WSR/4dtVZMg==	Zain@777	111111	2026-02-03 13:59:05	2026-02-03 13:39:54	2026-02-03 13:49:05	test
10	test.109	JLo3rcCP+98xzp7LagM8j1rZqWBo+b1ag0UBkAHc7Qk=	Zain@777	1111	2026-02-03 14:08:45	2026-02-03 13:58:45	2026-02-03 13:58:45	test
25	sooraj.a2solution5	iHuDpQNXa4gPAjdOsY4XnWOs4bGkUCjsKPWe+3ETBMA=	Hello@1985	111111	2026-02-09 05:53:34	2026-02-09 05:43:22	2026-02-09 05:43:34	sooraj sabu
20	sooraj.a2solution3	iHuDpQNXa4gPAjdOsY4XnTEkaBO6e/LenUJl+Iy2IcE=	Hello@1985	1111	2026-05-02 05:55:26	2026-02-05 10:19:06	2026-05-02 05:45:26	sooraj sabu
\.


--
-- Data for Name: user_notification_preferences; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.user_notification_preferences (id, user_id, new_offers, expiring_offers, membership_reminders, marketing_communications, created_at, updated_at) FROM stdin;
1	5	f	f	f	t	2026-02-05 05:52:24	2026-02-05 05:54:26
2	13	t	t	t	t	2026-02-07 17:32:00	2026-02-07 18:07:04
3	30	t	t	t	f	2026-02-09 10:33:55	2026-02-09 10:33:55
4	31	t	t	t	f	2026-02-09 10:37:38	2026-02-09 10:37:38
5	32	t	t	t	f	2026-02-09 12:00:27	2026-02-09 12:00:27
6	34	t	t	t	f	2026-02-11 18:54:15	2026-02-11 18:54:15
7	44	t	t	t	t	2026-02-12 15:10:10	2026-02-12 20:09:31
8	55	t	t	t	f	2026-02-14 08:40:52	2026-02-14 08:40:52
9	8	t	t	t	f	2026-02-15 11:51:24	2026-02-15 11:51:24
10	66	t	t	t	f	2026-02-16 15:25:51	2026-02-16 15:25:51
11	64	t	t	t	f	2026-02-17 09:36:27	2026-02-17 09:36:27
12	74	t	t	t	f	2026-02-22 15:18:00	2026-02-22 15:18:00
13	75	t	t	t	f	2026-02-22 16:01:40	2026-02-22 16:01:40
14	76	t	t	t	f	2026-04-27 09:38:31	2026-04-27 09:38:31
15	77	t	t	t	f	2026-04-27 10:38:24	2026-04-27 10:38:24
16	78	t	t	t	f	2026-04-27 11:30:57	2026-04-27 11:30:57
17	85	t	t	t	f	2026-05-02 09:13:44	2026-05-02 09:13:44
18	86	t	t	t	f	2026-05-02 15:30:47	2026-05-02 15:30:47
19	84	t	t	t	f	2026-05-03 09:28:10	2026-05-03 09:28:10
\.


--
-- Data for Name: users; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.users (id, name, email, dial_code, phone, email_verified_at, password, access_token, user_device_token, firebase_user_key, status, role, remember_token, created_at, updated_at, deleted_at, timezone, year_of_establishment, trade_licence, user_image, company_id, user_code, created_by, two_factor_enabled, device_type, otp_code, last_login_at, username, membership_plan_id, membership_started_at, membership_expiry_date, membership_paid_amount, delete_reason, pending_email, otp_expires_at, device_model, location_name, latitude, longitude, vendor_user_id, is_social, user_cover_image, send_public_notifications, send_renewal_reminder, send_new_voucher, voucher_expiry_reminder) FROM stdin;
14	anilnvis	QVmp/85ciBMsLEean4GLYVyLGL2YRsIwrwJ4iWuDm+Q=	\N	\N	\N	$2y$12$jW/a7Vu5uhOoKhTVIJH5KO2sof6eY1PcXuZXNFu0fl.Tx2shqNyeu			-OkgAtR6wNKTpRVWyjjv	1	3	\N	2026-02-05 05:04:01	2026-02-05 13:17:43	2026-02-16 03:55:36	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-05 05:04:01	anil71	1	2026-02-05	2027-02-05	19.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
7	test	UIN9umejtjhO+cdZrHjsnynD939Teohy3b/hrjh+PTQ=	\N	\N	\N	$2y$12$0G5Pw1KhRJpmc9HY20iReuDF.jVrYlgAnPs11pAeQFbdIALAvEJKy			-OkZ5DcPl89HTj0JTg9j	1	3	\N	2026-02-03 15:22:17	2026-02-04 10:23:31	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-03 15:22:17	test.11	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
12	test	no1KqmnFjD3kWVxpcQ514QGuTBHZb0HPkJklPGpKHHA=	\N	\N	\N	$2y$12$4SZuWBhC6dcnUUnXO.Rdn.DF11unC48XBOaF76QbqxBFWcqml4yVO			-OkcAo6STCDd-3HRdcPl	1	3	\N	2026-02-04 10:25:10	2026-02-04 16:16:47	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-04 10:25:10	test.20	2	2026-02-04	2027-02-04	49.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
2	Mike	iHuDpQNXa4gPAjdOsY4XncUAAQF06D6x9IKLZp0f0Lc=	44	xHZ/0QDzd9zOQE+YCqoBqA==	\N	$2y$12$sTiJfVjfqlW8N50pWYNpS.jMdlUCXeMDatOruBrxEFDpLTmix9clq	\N	\N	\N	1	2	tqiB35rVJGjJDRtiK4l9Whwq68ipHux8VQTcHhFSC6S6VlA1B03oREPn99Yi	2026-01-31 09:24:08	2026-02-16 14:21:29	\N	Asia/Dubai	\N	\N	1771251689699327e9578e1.jfif	0	\N	0	0	\N	\N	\N	sooraj	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
15	Haseebullah Khan	btqA72f7V9kE4oev4xn9vCsSz6dG+/NHmth2hGDC564=	\N	\N	\N	$2y$12$aIwHxtCumXuX2gP4W5VjNeIauSTNX74NoJe.1BW6Yi.H3X29bQ4FC	80|mssATA4q1TIsnOdZIQYitYfRZI8PEajPnjubauoz30a3c805	fcm_token	-OkhAQGB7rfJX2muyN2y	1	3	\N	2026-02-05 09:41:35	2026-02-10 08:13:52	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-10 08:13:52	Haseebullah Khan	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
6	sooraj sabu	iHuDpQNXa4gPAjdOsY4XnSiZnzo/DHrmlJWpItBIcNs=	\N	\N	\N	$2y$12$gFy9QdioZtU4UzWCz0b0yuNKCi1IR4dxDXLhqkMewxNqE73yQc0.O	6|GPyMv15T0NrbdJ4XM5sxf8P0GIl5kHi63hJTzChd008b75ec	fcm_token	-OkYRqXEC6S1qbhOkFqy	1	3	\N	2026-02-03 12:21:31	2026-02-03 12:21:32	\N	asia/Kolkata	\N	\N	\N	0	\N	0	0	android	\N	2026-02-03 12:21:31	sooraj.a2solution4	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
3	sooraj	L9E2HZ7N75psKVLekQqqucMssq/Hnnk3vinQfW5yrBE=	971	KIfZ5xev6RSSAIyWD35L0g==	\N	$2y$12$xTba.rieI6cUmt9BpG12fe4lZSeE69GoGQK98zv9y6OEKtDrEWUxK	\N	\N	\N	0	2	\N	2026-01-31 10:45:19	2026-02-16 13:37:11	\N	Asia/Dubai	\N	\N	17701085126981b660e6ac3.webp	0	\N	0	0	\N	\N	\N	glow	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
9	Test	fzTCs/4mQNtk/Y0R6KPjgeOpCTb108vR9X0MET5Nyoc=	\N	\N	\N	$2y$12$AUkot.iJPL4MoytK2jWFieEsQokqTweMtmyiYtEJLZP57NdYY1TXm			-Okc2vrIZFL__4_S93CD	1	3	\N	2026-02-04 09:50:45	2026-02-04 09:52:59	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-04 09:50:45	User	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
10	Test	+Ff0Tz9E2CwnJeWn/cbiToNF+uLGqiEZvwrITtKNN80=	\N	\N	\N	$2y$12$I2X3DQPlD5JR5BbJt4hOIOygaugqaVsrz/B3L6gwDiGdLjNsN8bEW			-Okc3nUYWVG22rW-rUsT	1	3	\N	2026-02-04 09:54:33	2026-02-04 17:53:35	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-04 09:54:33	New	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
11	Nas	N4HhI3bb5hA5lLFXeihDBA==	\N	\N	\N	$2y$12$bvaQtGjnhDjwDpyY0/k09O4467b8bGXAYXuSImrD8Dwdcg9g4bVou			-Okc4EMKEGCN4eYnhQa_	1	3	\N	2026-02-04 09:56:27	2026-02-07 16:04:14	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-07 13:53:12	Nas	1	2026-02-07	2027-02-07	19.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
20	Tom	Ej3OTuLFGAkIv9vVOu1YYSlWiQMzZIENB0ATyI/saLg=	44	3oQC08heJuPddfSF2Sv4gA==	\N	$2y$12$9ghd/D6/yhWVqigi6XuJ5u1IDJ6v302F3DTK90BdboUt96JR..n9u	\N	\N	\N	1	2	\N	2026-02-08 14:21:50	2026-02-08 14:21:50	\N	Asia/Dubai	\N	\N	177056051069889bfea6b67.png	0	\N	0	0	\N	\N	\N	serenity	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
17	Nasar Khan	zAPR+BDntvlRZELRdiX4XA==	\N	\N	\N	$2y$12$F7rr7T2o98hjxLbAlP3AiuhNcsWOenlvGGLt8QD.eKJpgvaJ4L6WS	42|v693H1dB40KzYOpi7bTlAMEyOwHuXswCsWuxdivF20831b6e	fcm_token	-OklkTagW1CXg9KgGk4x	1	3	\N	2026-02-06 07:01:57	2026-02-06 14:54:32	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-06 14:54:32	nasar	\N	\N	\N	\N	\N	\N	\N	\N	asdad	9.85550000	76.88550000	\N	0	\N	1	1	1	1
18	Hamid	oFc1oH2QrdauaHPrkwIC9ruAeAAYiz7SF+QULoeyeUw=	\N	\N	\N	$2y$12$PE7EXRQhOs5e9/ldiqH/z.nFGC8Weo2E1M7km37MAfA7vCVFBS98G			-OkrjGSDewjPDVaXTU_o	1	3	\N	2026-02-07 10:54:24	2026-02-21 17:20:31	\N	Asia/Karachi	\N	\N	17716943716999e9238df86.	0	\N	0	0	ios	\N	2026-02-21 17:20:14	HamidRaza	3	2026-02-07	2027-02-07	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
23	sooraj sabu	m/RMUJBsnlRb5bMAVWM4fJRJ+bEenMa5IsieidNh27s=	971	4ei8So0hp36gGMJTz34+bg==	\N	$2y$12$uM/yugBoTzBkDbHzWeXUmO6zO/ZNjWSfE2q8oK2ttc/h7N7dawNqO	\N	\N	\N	1	2	\N	2026-02-09 07:13:37	2026-02-09 07:13:37	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	sooraj_vendor	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
16	anil	eWrUHyZ1EISOg2mndeN7fA==	\N	\N	\N	$2y$12$BHw2BpqbN7I4L/4WNYp6IuFdbol60Jm10eZh0E1nkrGTVc9u3jCRi	72|4HFHVEtBKNQUc88DC4WfoR3VQ3kUZGEch09xleUp6315e244	fcm_token	-Okhx9cPZQRhIgxc99R8	1	3	\N	2026-02-05 13:18:54	2026-02-09 05:41:15	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	1111	2026-02-08 07:06:40	anil1972	3	2026-02-09	2027-02-09	99.00	\N	eWrUHyZ1EISOg2mndeN7fA==	2026-02-08 06:45:42	\N	\N	\N	\N	\N	0	\N	1	1	1	1
24	sooraj sabu	UpHuX5l43XiPN0ryLd+heZ97Fc/NNqc4zk91qIzMPdo=	971	7klszK7pvPi/nNdgASOErA==	\N	$2y$12$6ijbjP2jagywqLLjARjcEOJLuKqLg3B6yKYdpNLWVu9MbgTnGwJSi	\N	\N	\N	1	2	\N	2026-02-09 07:25:28	2026-02-09 07:25:28	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	sooraj_vendor2	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
25	sooraj sabu	vceVOwAktNO9yV+gDl4mNDlgEfAk/J33IJMolG+8CEk=	971	edWJyb15nGs69R/o4cgULQ==	\N	$2y$12$tSEmv/SWvUOCpBeaxKsaBeyINSDR.DwPZcrVOVcqOPikDkpRg4022	\N	\N	\N	1	2	\N	2026-02-09 07:28:56	2026-02-09 07:28:56	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	sooraj_vendor23	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
26	sooraj sabu	myvFenvnvECGnX32EmHOlELopvScEc/vs3wzdU0tqps=	971	YUCtJV27afslX/ZbwZrM8g==	\N	$2y$12$RV8ZoevoRQgddxfK856y4.4aSl9kyVT6rQoLdHE37tpvLuoGzFbBK	\N	\N	\N	1	2	\N	2026-02-09 07:41:13	2026-02-09 07:41:13	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	sooraj_vendor234	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
13	Zain	MF+8GrobnZjvoAjxDwtu+PaH1KN+e0Zpzb+z8A54lW4=	\N	\N	\N	$2y$12$Z3Boh.80/AG3ROCwpxsGKuKSB2fVppfW7sJqExXXUN2NfD7uK7do2	53|cQCX9uzKacB3BD6RVRo4g7jiNHkBRbfF0K7pnO6V3cfebe75	fcm_token	-OkdRPC1wVkedMgXd1Ak	1	3	\N	2026-02-04 16:17:18	2026-02-09 10:27:38	2026-02-09 10:27:38	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	1111	2026-02-07 06:27:20	test25	3	2026-02-04	2027-02-04	99.00	\N	M/4c4frpZsZ5WUFUmOLwvyThVcFMv1+QfrCK5v7DgD0=	2026-02-09 10:22:57	\N	\N	\N	\N	\N	0	\N	1	1	1	1
27	sooraj sabu	FHC3VWXvtm6nsIBOAS48Bbzc4WbdS5wn5xBgZYgaX58=	971	ByVVeyb/LR7bVZI59ctfHg==	\N	$2y$12$fa.dOg7llJWXBRKwnIeWW.GhUWiIzXIzHlf7qOSG3PFgDxGk0hDR.	74|6vS20eiRBnedSDKgVXz12DOHm3W1l7Z4bUhyJ2tF03c8f20c	fcm_token	-Ol0OMcYXQMEQPp7_CZB	1	2	\N	2026-02-09 07:45:40	2026-02-09 07:54:55	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-09 07:54:54	sasdas	\N	\N	\N	\N	\N	\N	\N	\N	asdad	9.85550000	76.88550000	\N	0	\N	1	1	1	1
44	Hamid	nF36YXa4IpDt4k8+4L6tHG6azzsOTCopiKtA4BF4tEQ=	\N	\N	\N	$2y$12$EwCi3K7EqA2jzsQrX8WIKusY2YECegzTadf00agJjz87Rnie7T21G	220|xbZp1i79ZmKvRpCrSWthsf6eh2ofG7wM74T1POiD6c9eba4c	cz4oWMQQoEHZolJXlCio-t:APA91bGi6PWYa2OBGfmtZLSf4SAqd8dL4xPE3fYKDwv4V70nTzxs5s4iR8Sb8TxgWi0-ZrVu-SNjrPuK2xHSwUTR-gWYZxbmHb3vQVC8M5DkfqvVOThK5D0	-OlGvDsi_0ZE35jEkCHr	1	3	\N	2026-02-12 12:56:47	2026-02-21 17:43:55	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	ios	\N	2026-02-21 17:43:43	HamidRaza1	3	2026-02-21	2027-02-21	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
35	test	HEGrvnGTwUVIGY6wxdXqveu2et+Unwi3TgXSRyM/Sg0=	971	8hR4VMydcFosYMYv25yjsQ==	\N	$2y$12$sD5JqMkJStGglUAqR9IZe.YKC7F6Bg6xCtqhoylJjc5FDLBhir7bu	\N	\N	\N	0	2	\N	2026-02-11 04:59:48	2026-02-11 04:59:48	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	zain	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
21	Jon	Kf/sEVXGa2agF+IChIy4Rw==	44	5yswPXpLAZtqvI3JVARZxg==	\N	$2y$12$Vllm3sUpoRy4CeUTAr80l..4WG.BAKePINcEmCpSflpEs8ibF0Jsa			-Olauxg1N-fYqDxJREul	1	2	\N	2026-02-08 14:33:52	2026-05-01 13:12:01	\N	Asia/Calcutta	\N	\N	177764112169f4a6a145a55.png	0	\N	0	0	android	\N	2026-02-16 14:47:38	peel	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
29	staff name	y/BVUh4DEJT6Ck5Hq50vmfEMPXy4qmX1kwQTXyVpCiQ=	\N	\N	\N	$2y$12$S5xiuN5Ck4dEjAMAPwisDe.gZlIRYv25rDYm.0U9UeGG9q43rrYS2	\N	\N	\N	1	4	\N	2026-02-09 09:19:13	2026-02-09 09:23:04	2026-02-09 09:23:04	Asia/Dubai	\N	\N	17706287526989a690f3e69.jpg	0	\N	0	0	\N	\N	\N	staff1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	28	0	\N	1	1	1	1
36	tes	B7BMA3LmmCk8I7eHPC3llYEFXZr/AKUTSUSFd++xUPc=	971	oK0kx0FPNITLUTuhmgi+lQ==	\N	$2y$12$riYOrPVyiM87MMNEMEO06ebaPUbPc7S1HLj5rW0.Ugy4mKNy34k1y	\N	\N	\N	0	2	\N	2026-02-11 11:17:44	2026-02-11 11:17:44	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	test	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
37	Zain	yBsNo5lac6KvL7Ym7MNsAS8VJOvkTHO0y63xbIVbWiY=	971	LOZl4QbXIwXWrimKJ1h3Dw==	\N	$2y$12$uvEX5VpujhwSAbJSc.03aemllZzbuKccEGzHqFbIzX0o0RixxpDqO	\N	\N	\N	0	2	\N	2026-02-11 11:24:18	2026-02-11 11:24:18	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	zai	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
30	test30	m7GK/56nn4djuQKdInclwdtQQCTHfubVGmSFTeOPtSc=	\N	\N	\N	$2y$12$BQKVsJYFprVMzKC9.vxvcOsM8RnUKXAFZasQcpAw5f0nmRgKxpJmG	76|ogMYnabJJ4iwL2vclXkF3WCBEqBUojOqLHmMbbEG3f5c9db6	fcm_token	-Ol0xhM7Q1ZMEelNC9KX	1	3	\N	2026-02-09 10:33:40	2026-02-09 10:34:02	2026-02-09 10:34:02	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-09 10:33:40	test30	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
38	zain	WbOS/qq/64Prp1HYBxyah1c5o6TuzAI4jJxFVjdd41A=	971	Aqsg1E8+NRgEtH2qVnBqYw==	\N	$2y$12$KrjXy/l5jYXJSg60OjZxVeqJAGthjsaqxp1Kbwi9cIYdz8cmsModm	\N	\N	\N	0	2	\N	2026-02-11 12:03:11	2026-02-11 12:03:11	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	zain60	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
31	test40	DZ/AA15+haVgsAGDu7QF2yJhxN5y6EyJubX+ZiqkTUM=	\N	\N	\N	$2y$12$VqovEgEElliM9tf7sqHm3OM5ysUL3rcRAD7V1Hv9b64Z0EI3.EsDe	77|FOcA86f6xIMMojjXMQ65u2ciVFKLlIUWiSTQGauJ01a55090	fcm_token	-Ol0yZ9Vhxqi2gi3w-cD	1	3	\N	2026-02-09 10:37:25	2026-02-09 10:37:42	2026-02-09 10:37:42	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-09 10:37:25	test40	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
40	sooraj sabu	pn3K8ueZpVTBkzIgYDfyNpl6eBqhoe2GHgF4VUI5QXebbmgUVwXymFBF6nvGMyg9	971	O8jEUOXxwQJn4hcP4TztJw==	\N	$2y$12$4Yy6v0e3T0l8Ao3umgPuwuriOAlnusKEqU3pY8Jj5AfMoGMKCTsNW	\N	\N	\N	0	2	\N	2026-02-12 04:47:37	2026-02-12 04:47:37	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	sasdass123	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
46	test	3tEhn/LQuDtArI9We/chIA8oPjYFffq52A+ji/EEsKU=	\N	\N	\N	$2y$12$JoETV.lHRJGjf.TYP1JojeOizxtaORU3LoueTyKQg7eSTeUN8EJ6S	\N	\N	\N	1	4	\N	2026-02-12 18:10:40	2026-02-12 19:00:02	2026-02-12 19:00:02	Asia/Dubai	\N	\N	1770919839698e179f97952.	0	\N	0	0	\N	\N	\N	staff	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	33	0	\N	1	1	1	1
32	test	3JzPRoK91vTptzdFX4NE13rvC4Pli4rMjLRSczy58uI=	\N	\N	\N	$2y$12$FDmRsET0afdJs92tuahS1OCjVTT3R9DXqqsXZLFY4Yf00VM8vXXPS			-Ol0z9DSm7K2AiZBZX30	1	3	\N	2026-02-09 10:40:00	2026-02-09 12:05:31	\N	Asia/Dubai	\N	\N	17706381806989cb645def1.	0	\N	0	0	android	\N	2026-02-09 10:40:00	test41	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
34	anil1971	NuYO9WMITVtsMBisggAArg==	\N	\N	\N	$2y$12$QWFeUuLsATFIkwypYQteGudyFxZZ/WHlXXTUKLPNX37G.sVjQ7CgS			-Ol2_EsMdX9p8Y0-aNLs	1	3	Y3X8edDoXRjpnVk6zv3XCkVhhdOUQ9KbKQPMUmDUHAM6jkrcQ3GrScSC3Zkh	2026-02-09 18:06:02	2026-02-16 08:35:41	\N	Asia/Calcutta	\N	\N	1770660393698a2229b0ec4.	0	\N	0	0	android	\N	2026-02-16 08:34:57	anilnavis71	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
28	sooraj sabu	LnPgUBwH2GUJOmIz9L7h7QGLbgr0boPd74IT0yFna3I=	971	kJ87X3WunGMQe8hqOT5wKg==	\N	$2y$12$QQaEeFmstvcFza5SJly0FuB8PwkaUBbQv6CF6SlGgzcoFBx5zaTNG	84|4kJZt9umVCPg6LWjx6bAyzwACNyf9vWsYr54rVuu693de059	asd	-Ol0R1Tz9fBMr2suvbC5	1	2	\N	2026-02-09 08:05:45	2026-02-12 12:56:54	\N	Asia/Dubai	\N	\N	177062480169899721472de.png	0	\N	0	0	ios	\N	2026-02-12 12:56:07	sasdass	\N	\N	\N	\N	\N	\N	\N	\N	asdad	9.85550000	76.88550000	\N	0	\N	1	1	1	1
33	Robert	dpVyKm4Z/Gno+VQZV1LbNA==	44	9MusxyOZv6RPt0pCTyphYQ==	\N	$2y$12$CIoWzbRQ9f5.e4jLpoShS.dk4M5NkiV1z9bwTmeqShjaRWp/hP2Ve			-OlHuHVBnxW9FvkJedwy	1	2	\N	2026-02-09 15:26:54	2026-02-14 04:15:58	\N	Asia/Karachi	\N	\N	17706508136989fcbdd2078.jfif	0	\N	0	0	android	\N	2026-02-14 03:49:33	ibisuk	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
45	Hamid	UZWeqCu9SQLTxLHHG2wGTAupQMbD0eYVa1YUgEXrI5M=	\N	\N	\N	$2y$12$7uaTkEQPn9E6udTA7uBmMuFYQ8TaG2h9nbKgR1.depJXilN3v3CsG			-OlGxajNZ13njseoLf6j	1	3	\N	2026-02-12 13:07:09	2026-02-12 13:49:11	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-12 13:07:09	HamidRaza2	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
41	anilnv	+0byDIUQK58sg5+aCpDz4SGV4GjqaMNOK1j0lQ+sGoY=	\N	\N	\N	$2y$12$q3rwJ0srDLBGE4aCw./AVuk3ccuZcMRxJRKk7sNFadxTVW7d898tq	219|1UOQWJBSjauAzwUiFJP4PPZGxZawqVXB4npj4IhV47d40c70	dwExDwgWI0SestoEL_e_0p:APA91bGjyb7sD2LGbQ4b9SCdVmP2UDvhLeHVwA6tvl2VBrFhTUBIOaAKtCG1TC-1WUstyuPMndBhG8_SNkklRUxq_LaUaWU4TiS6HCZS0md806IbTWVIDhQ	-OlGClnGkuet9f1CVl-c	1	3	\N	2026-02-12 09:38:11	2026-02-21 17:31:46	\N	Asia/Kolkata	\N	\N	1770889166698d9fce2c7e1.	0	\N	0	0	ios	\N	2026-02-21 17:31:35	anil007	3	2026-02-16	2027-02-16	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
42	tes	jev/OBUUBHwkzrF1BIpM3rcRo0DwVHmQ4alN8pwJ6Ps=	971	Jicd4xR6T6/C+8sn/T5fww==	\N	$2y$12$Z7XMDMT2wOz0QC3tJUN.0eUFHSpFu1.veP8NCYdRsun4Y61zfahGS	\N	\N	\N	0	2	\N	2026-02-12 11:48:36	2026-02-12 11:48:36	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	zaintest	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
48	zain	HEtVNwr7jD7ctcVceVE85VVtsfgU+5gzbGI7ZOT3/Y0=	\N	\N	\N	$2y$12$Vs9CPFJtLBaoLxE4vmE6U.A6cYGOLQ69iYeHK8Kiaal0cbQfqz6YG	\N	\N	\N	1	4	\N	2026-02-13 03:58:46	2026-02-13 03:58:46	\N	Asia/Dubai	\N	\N	1770955126698ea176c085d.	0	\N	0	0	\N	\N	\N	staff11	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	33	0	\N	1	1	1	1
49	Hamid	vMF7AfcasQiRPef2Wkz3ddZ7aSp0tb9HCKYqKRmhmj4=	\N	\N	\N	$2y$12$CHh5saUMk6jtcgIA9AzkVO1IVz.WyEeJbdUfbD.XEscbwX962Ynf2	186|vMudL4RVw3gAwkzQeUqJzkxb6PL3zt7YNeYgSApva0e6b712	fHVRiGfyRU-HUWX2uKrSD1:APA91bHsgq_cikKTC6Z5GnKuPgeDHeeX09ynbpa2DYl_tmTIOMkftBVcvG_IUbAUFhKvhmwL0ir4v85yydB8LeWZnhc3KnooKUJoiB7nqaKUGRwaaEi3l-E	-OlLp-RtqbnoeY0SVN-W	1	4	\N	2026-02-13 06:47:39	2026-02-16 13:08:48	\N	Asia/Karachi	\N	\N	1770965315698ec9433abc8.	0	\N	0	0	android	\N	2026-02-16 12:14:54	HamidRaza3	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	4	0	\N	1	1	1	1
50	Hamid4	hEGkuh99qYzDet7BxjDiitq5scePyzLwCQlYwzJ2FsQ=	\N	\N	\N	$2y$12$yz0fYKe6ppHexIMn4bkZd.lHk9PLP/0t5yiIS7QS1Aio.dcqnuan.			-OlNK4yTgIDqlJHfCJ38	1	3	\N	2026-02-13 18:47:29	2026-02-13 18:51:39	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-02-13 18:47:29	HamidRaza4	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
61	Hamid	wrgSeMwsiLiyFwo0GO/gAyR7NyQoK6omZdx0jz9VD6Y=	\N	\N	\N	$2y$12$dZ.n6fB3k.PXxI81FPnYLuqk/gq9IY8U6nfIp4j2swYG2euX0aE8O	\N	\N	\N	1	4	\N	2026-02-16 10:32:45	2026-02-16 10:33:19	\N	Asia/Dubai	\N	\N	17712379996992f26f50d4f.	0	\N	0	0	\N	\N	\N	Hamid123	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	57	0	\N	1	1	1	1
52	dev	soorajs@yopmail.com	\N	\N	\N	$2y$12$pxpDVdw1mZVss3FyHO9XKeYRe.DIjC5NNIRbG75a0v.tJsjKeQWza	129|KyP2rtnKzh3vNOlu2uGknQWMDb0RKPvGKaIyTxThfe095294	fcm_token	-OlQ7UUUKO4vUx0FUikg	1	3	\N	2026-02-14 07:51:17	2026-02-14 07:51:18	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-14 07:51:17	soorajs	\N	\N	\N	\N	\N	\N	\N	fxf	asdad	9.85550000	76.88550000	\N	1	\N	1	1	1	1
55	Screenit Partner2	c/ohIadAhbeAV/xGawok7K66xsVWhBjDw2GfYTEAQvg=	\N	\N	\N	$2y$12$h8oM6Jh4r9CzvxoZGp0ux.pudBAK7ZrXp7TxFy3z1Far7cdBzm8W.			-OlQIk0yiS2xFtr-RRyw	1	3	\N	2026-02-14 08:40:29	2026-02-14 11:25:16	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-02-14 10:42:30	screenitpartner022	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	1	\N	1	1	1	1
57	Lee	lKjqZVB2RJNXor/yTu0/Bra/FlwI/wExtUpY1l4RywU=	44	KR6tKqTZGDXoqtoKsivsmA==	\N	$2y$12$KCnk/mE6am9Qyn0hSkwMF.JYg3b0kzE5dtyOkmzHo02gFTJ8MwCiC			-OlWrf2eZ-kmxKooHaE3	1	2	\N	2026-02-15 14:57:10	2026-05-02 08:55:36	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-05-02 08:49:36	anil123	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
39	navis	Srjsh2H8+uvuwvzSZt4G0g==	971	HFtxfs/d80lEJ4j6K2GKqw==	\N	$2y$12$BLYLqPMlHmKa4rDbyxktBefjihVdycuEL8KRFuDE/LlM2MLibRqMm	\N	\N	\N	1	2	\N	2026-02-11 16:24:45	2026-05-02 08:28:33	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	navis007	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
47	John	HPj/oPr55zOpOjsOD0s/IA==	44	rbSzIqFjye+VQDC4Q+lqWg==	\N	$2y$12$eYruBVSQBsjJOam4Johl1eTytmd0XlBvp43nyphl81JQerVAL9EOC	\N	\N	\N	0	2	\N	2026-02-13 03:05:32	2026-04-19 18:51:11	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	ukstore	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
53	dev	bTtLTqqB/Pxjlgpf54S7Qv/Hrn4K0Gv27H2i4d6fDrM=	\N	\N	\N	$2y$12$aKr5brs4VXfFtReccBULeOAF7.e2hr.NxCwuL2iBukZ.eAeN4NWIi	130|eTKalGI4ZGjhiLL053jOZ9kxaRe1OLFoD6fTUfZB7f82a463	fcm_token	-OlQ8gCs7h2yHOkDr-nF	1	3	\N	2026-02-14 07:56:31	2026-02-14 07:56:33	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-14 07:56:32	soorajs2	\N	\N	\N	\N	\N	\N	\N	fxf	asdad	9.85550000	76.88550000	\N	1	\N	1	1	1	1
54	sooraj	c1b1XZYDNJ9euLXC/XEDAl4+hpx8AbYvJLckFrMP1aY=	\N	\N	\N	$2y$12$D3OSlM8qlPkZCusbyQhtWemQ5TYIbqg/FwSWf9h0/lHVzd2fRntbm			-OlQAL81xa3HZIPtaxdv	1	3	\N	2026-02-14 08:03:45	2026-02-14 18:30:14	\N	Asia/Kolkata	\N	\N	17710929536990bbd922b4f.	0	\N	0	0	android	\N	2026-02-14 18:22:32	soorajsabu117	2	2026-02-14	2027-02-14	49.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
56	dev	FawLzimJjVZyNAW/34ATFxkryoSddfzGhP42LE4LQcI=	\N	\N	\N	$2y$12$/gXL1CT9QoWctbxo09iqlOh0Q1DAXvjbH0xIcCHct8wi40mrylvIC	136|s6y04sB8sSXA9am4TU8pZw0ADPmmblYqeztMjqHa751e9d94	fcm_token	-OlQU0Z3WPmBLnuv8kVd	1	3	\N	2026-02-14 09:29:44	2026-02-14 09:29:48	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-14 09:29:48	soorajss	\N	\N	\N	\N	\N	\N	\N	fxf	asdad	9.85550000	76.88550000	\N	1	\N	1	1	1	1
8	anil	vUUjzKFRhlEt7reyGy/uHKTJsHLJut7jRTrNV4wq4tg=	\N	\N	\N	$2y$12$MjbVmMIeEPRFqpuNtO0woO55v16M90rLbM4Wib1MbsKYc1iT/rz.y			-OkaZ1omx4FnYx9wDMMQ	1	3	\N	2026-02-04 02:51:48	2026-02-15 22:41:46	2026-02-16 03:55:16	Asia/Calcutta	\N	\N	1770927075698e33e353822.	0	\N	0	0	android	\N	2026-02-15 15:34:12	anil34	3	2026-02-14	2027-02-14	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
63	sooraj sabu	M4wrO8Djyoa4gXu6XrAWol/awy3H1rZZ1HkQPaGBPvk=	971	2BvsXRcSAc4meM+AQapWiw==	\N	$2y$12$oZ7f.t5BmUXF7vKv.kDfwukdYTzttUvCgz5rm8qpR.VUVW3rP8Gji	\N	\N	\N	0	2	\N	2026-02-16 11:38:27	2026-02-16 11:38:28	\N	Asia/Dubai	\N	\N	1771241907699301b3caeda.jpg	0	\N	0	0	\N	\N	\N	32423	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
59	ANIL NAVIS	QVmp/85ciBMsLEean4GLYVyLGL2YRsIwrwJ4iWuDm+Q=	\N	\N	\N	$2y$12$6But/4Y5x/nwM9S.di0CWe0/2C7hUjTCB1qurgQYIRPJShVCcCyTy			-OlZaxXxRYjCCXbrS6rC	1	3	\N	2026-02-16 04:01:00	2026-02-16 08:28:54	\N	Asia/Calcutta	\N	\N	\N	0	\N	0	0	android	\N	2026-02-16 04:01:00	anil	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	1	\N	1	1	1	1
58	navis	YMccMFeYGR8IfEPKAI/dvrxRFk7y7erm3cxsqAmaty0=	\N	\N	\N	$2y$12$ZSAFmTApTdaR6DDXw1QmZuQV/683ExkaWpbMz91/V86bLAQ6Rl8BS			-OlZ_UpmveVK_UsPDBa0	1	3	\N	2026-02-16 03:54:36	2026-02-16 04:00:17	\N	Asia/Calcutta	\N	\N	\N	0	\N	0	0	android	\N	2026-02-16 03:54:36	navis71	2	2026-02-16	2027-02-16	49.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
65	Anil	oz8OrYkUCZ1LmP11TfJpz3XSxld/ea+tvcyu+pT77GQ=	\N	\N	\N	$2y$12$ECjgGpyVsIkw7EzK8YnMr.zcVoaeE/wnv.FjZKgWZDThqYsA4pjzq	\N	\N	\N	1	4	\N	2026-02-16 14:49:19	2026-02-16 14:49:19	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	peel007	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	21	0	\N	1	1	1	1
60	test	FNyvYu0w2iJo5axr+v4jmQ==	\N	\N	\N	$2y$12$8b08GK7RCru2sVP29gExSeIa79Uj0GpzhN.sp/HX0vJA2OUP/8q2K			-OlZjPT5PVJGLYpgjIMN	1	3	\N	2026-02-16 04:37:55	2026-02-16 10:06:32	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-02-16 05:35:31	zain10	2	2026-02-16	2027-02-16	49.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
68	Anil	KyRcKbsdTV6FoxdyUjQ23n6X6TLX/1dJhxdDCtA+604=	\N	\N	\N	$2y$12$eFRuZkzl42ZPxJXL/qScC.Z4Gs1CDIA6Z5OTx72lNVzgwaI8lqC8S			-Olb6HTAW6rpWvomB5q0	1	4	\N	2026-02-16 15:40:37	2026-02-16 15:54:20	\N	Asia/Calcutta	\N	\N	177125643769933a75c5dbc.	0	\N	0	0	android	\N	2026-02-16 15:52:42	baskins	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	67	0	\N	1	1	1	1
51	sara	B9MbLOSj99bzszl8L1at2g==	\N	\N	\N	$2y$12$w45UjNNEIxG4RYr8PFM9qOL7pgVUNMAMYGceL4H26KOTL.IgjzepK			-OlOMegT_lQZeXezlE2r	1	4	\N	2026-02-13 23:34:37	2026-02-17 10:11:41	\N	Asia/Dubai	\N	\N	1771025677698fb50d2408e.	0	\N	0	0	android	\N	2026-02-17 10:09:31	sara71	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	4	0	\N	1	1	1	1
71	Lia	Jzic7vw9vevzfpkTPEe3WQ==	44	TB2cQTYkg+G65rSEhbghHg==	\N	$2y$12$x3M5EQ2OMrKzVsLRx7gIy.uNPSNc4rQPdvZDIx5yOLyp4cmTqBe2i	\N	\N	\N	1	2	\N	2026-02-16 18:21:23	2026-02-16 18:21:23	\N	Asia/Dubai	\N	\N	17712660836993602380bc5.jfif	0	\N	0	0	\N	\N	\N	pure	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
73	James	tzsZ6hc23Ochjho65biKiJm58kWF4vi5CGifDWlq+TA=	\N	\N	\N	$2y$12$NsHxKEvCe4T4634ZSSMrQuLXsjia/px.RaJDMSqav/4/NC8zsSZei	\N	\N	\N	1	4	\N	2026-02-17 10:13:38	2026-02-17 10:14:14	2026-02-17 10:14:14	Asia/Dubai	\N	\N	177132321769943f51caaf2.	0	\N	0	0	\N	\N	\N	james2233	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	4	0	\N	1	1	1	1
64	Hiba Ejaz DXB	w5YRUVsUPQx2S1hYZJZuOyNG3oNl4mYmVs4prbwr0ho=	\N	\N	\N	$2y$12$2kUqxBwDszI/Ogx/z82roOk.U6jAjxvQ7O3EylqxytqOjbCtiPfae	210|7hDhsNPk2qHBdCJxqzRzwhBBe7OEHg5jf2oLWoOc2dad9970	dlb-c1tSQy-nJkXJGa0qGI:APA91bH-dJT6M3YPFVg1jnrkCIPgQ_bYnYG9ME-s9_4hTN4ClEMMCRBDx9yxPpf1WepICkRvGvHw3H598UYR8EiXeFhmIXzMPQd5vm3tEglOxeJ9Gp_k_JE	-Olauue3RsERcD8-hE1G	1	3	UJkywdYe8mbCSwXtjanzWIUZOFOsy2UuUZVMAlKQFFBMGYyXjqpbpMRfBtN5	2026-02-16 14:47:25	2026-02-17 11:31:11	\N	Asia/Dubai	\N	\N	177132067369943561b4839.	0	\N	0	0	android	\N	2026-02-17 11:31:00	hibaejaz977	2	2026-02-17	2027-02-17	49.00	\N	\N	\N	\N	\N	\N	\N	\N	1	\N	1	1	1	1
74	Ajaz Aslam	9bvo5FPoavEzVoo8c7b1vcHvX+3z6GbLtENzfbyIHWk=	\N	\N	\N	$2y$12$Dugxy/6HmHRetrDCDmrr0Oj/bPT1TNHjq109VP2nx4phEW7q1QNxG	222|sLtqXelGe3N4808eZqfdLQ8yVJfNTBUN1qndFE0Qee9fee18	eQnBeKrSTP2G43TUUlMWXo:APA91bGPLBbbR6c1-a5DuXa5UjrSlKSiZepcCyChg7J-18CUnBJqmIIczKRfbN7jyrMZGwZChMJHpaue9Pl6oh5gE_Qbm5KIh_yoSDUlAnttuGMWZsRDH5s	-Om4hZPe1mhWrSUmJSIl	1	3	\N	2026-02-22 14:17:20	2026-02-22 15:22:32	2026-02-22 15:22:32	Europe/London	\N	\N	\N	0	\N	0	0	android	\N	2026-02-22 14:17:20	Ajaz	3	2026-02-22	2027-02-22	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
75	Ajaz Aslam	9bvo5FPoavEzVoo8c7b1vcHvX+3z6GbLtENzfbyIHWk=	\N	\N	\N	$2y$12$tFQD2VGI0aiK3U7m2xITeuH9eR9k6c4ZOW730HWifFEcD3L3xzvUG	223|0H57hYCg4IZEOgFVvxF8uUGODkHXjmRnfpi0Y37Q557018be	eQnBeKrSTP2G43TUUlMWXo:APA91bGPLBbbR6c1-a5DuXa5UjrSlKSiZepcCyChg7J-18CUnBJqmIIczKRfbN7jyrMZGwZChMJHpaue9Pl6oh5gE_Qbm5KIh_yoSDUlAnttuGMWZsRDH5s	-Om4x8u4EOoA4HDp2AXB	1	3	\N	2026-02-22 15:25:26	2026-02-22 22:33:26	\N	Europe/London	\N	\N	\N	0	\N	0	0	android	\N	2026-02-22 15:25:26	Ajaz Aslam	1	2026-02-22	2027-02-22	19.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
43	test	pUr565b9sMsWBHPEdjGn480rlS4GjtgLP7I2CNOPDQI=	971	2b0XwN9bgQR5fxhYGLAFEg==	\N	$2y$12$JodrTTDRfFo7R1QCoy.8D.n0fUhSo6cSSKPfK6tdzgrsCd2hfmoW6	\N	\N	\N	0	2	\N	2026-02-12 12:06:40	2026-04-19 18:45:56	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	zaintst	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
62	Hamid	DkeKi87LJXzEpFEdCNTPmwnixKB+5SKKmUPZ3xUb9vA=	44	gMWilpWH1MF+crkGS2brKQ==	\N	$2y$12$IjYFvGlIwzxMEYpkEYPF3OnNL9cumST.52kRAQYXjki.1SxHe/oQ6			-Ola1JXLd_JaQ_CyZ6Rx	0	2	\N	2026-02-16 10:38:41	2026-04-19 18:51:14	\N	Asia/Karachi	\N	\N	17712383216992f3b1a1fd1.	0	\N	0	0	android	\N	2026-02-16 10:40:09	Hamid001	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
67	jo	6FGadIPPi0kU40DMLYQiaf2QKYA0BMAkNMldfis9OCk=	44	fx8uZPTVeT8ByKk68YeiPQ==	\N	$2y$12$VQzqHbVFz3/aTirEZDdeU.gv4pTi7H9hdoz6a.Ru3d2pyxXULobq6			-Olb5lrieS_odQdX8-Pq	1	2	\N	2026-02-16 15:36:56	2026-05-02 08:31:39	\N	Asia/Calcutta	\N	\N	177764368669f4b0a67812a.jpg	0	\N	0	0	android	\N	2026-05-02 08:30:08	baskin	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
69	Lee	/fDMTZJQTRiQdkGq6Zebsg==	44	6ddugD5j1XRCdrgusTG0Ag==	\N	$2y$12$6MPymh9tFACSRhnbCH0fpu/NexlMaieuBGXCVkdh8tx8n57XODoRK	\N	\N	\N	1	2	\N	2026-02-16 16:50:16	2026-05-01 13:30:56	\N	Asia/Dubai	\N	\N	177764225669f4ab10081ef.jpg	0	\N	0	0	\N	\N	\N	carguys	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
1	Admin	admin@admin.com	\N	\N	2026-01-31 05:54:28	$2y$12$sd4fOUs8ikX4S1/0rXO7lOniVi2Uf5iAfAo5rRqjC1mzzZt2QcjwO	\N	\N	\N	1	1	\N	2026-01-31 05:54:28	2026-05-04 17:55:59	\N	Europe/London	\N	\N	\N	0	\N	0	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
70	Wood	p83+B2cJPoNRBOtdVBt7SA==	44	drwYfrIlC5K1sAAQ7NbnuA==	\N	$2y$12$SW3JYTH.uLA3Yh6wctqojOE3EvAWSCK6de3puUKmeb1AkzvxOJypO			-OrcE9exR643lvsWYdNf	1	2	\N	2026-02-16 17:51:15	2026-05-02 10:52:11	\N	Asia/Calcutta	\N	\N	177764441569f4b37fad1e1.jpg	0	\N	0	0	android	\N	2026-05-02 10:29:42	marriot	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
72	Leo	Lgbf+xXZ9la6rwWRrQE5QA==	44	F5o6e3/t3rdQollpZriSXg==	\N	$2y$12$FoRXlplUr.56xfi.e/8jm.gB1vMcymfYXUjLMkj/3Y35xGqPklSk.	\N	\N	\N	1	2	\N	2026-02-16 19:09:16	2026-05-01 15:05:58	\N	Asia/Dubai	\N	\N	177764795869f4c1569e12f.png	0	\N	0	0	\N	\N	\N	omg	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
19	new	HkLXgRgfZjQIRSuloSnuME5cu0sCKFydP2Ki88t9Yrc=	\N	\N	\N	$2y$12$sPifQ09zhzL5xUEBZu7kT.1x9cTxa9TImlK1E6yH6HH5rlk4djABe			-OksqJZzxAdHstV3boKa	1	3	\N	2026-02-07 16:04:49	2026-04-27 08:48:19	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	android	\N	2026-02-07 16:04:49	user	3	2026-02-09	2027-02-09	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
81	Sam Billings	JpMIZyPrzHpokRpb826wk552RLcRWt0VfJqjji7ApEQ=	\N	\N	\N	$2y$12$jUbp1zI8kZqLISuuTt1/FuXtWz3aKl9dMSkb5/JWu/vZmc0uPzVse	\N	\N	\N	1	3	\N	2026-04-30 10:53:22	2026-04-30 10:53:22	\N	Asia/Dubai	\N	\N	\N	0	\N	0	0	\N	\N	\N	sambillings	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
79	Haseebullah Khan	DwGoaSh7fK1+OgLpPcLIvFdh/gNf1tkKGaDKNN/on0o=	44	GwBDbgb/ffV9tC1VdSOeXQ==	\N	$2y$12$hwNrhLGVmdYpOEFNuR70setXCr.sx7hLB8CJLNDUcgbAFzky2Vnza	\N	\N	\N	0	2	\N	2026-04-29 12:24:58	2026-04-29 12:24:58	\N	Asia/Dubai	\N	\N	177746549869f1f89a3b6ac.	0	\N	0	0	\N	\N	\N	Ahmad	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
76	nasar	+FX/zC+kCGNcv0y7frWHdQ==	\N	\N	\N	$2y$12$C93dRKhjpdMMYWWkEMnjr.8EVMSX.Hlju3TL.cKhOdDXSN1f2XiRO	224|ccEedI68LHYlHRh0gE3rCTrt8iqqvp0LB8xHMbSNb75ae207	cAl7zcW8Qjqegzq1K8FV73:APA91bFx24of6p8Xg9eODhbSbWW5Fg1-tyFw4IzTXRCPkCPhRJlj-mrGkrjDblwfF_1djx2irQC4SokWthywD8a9DQa_9n4USvbboKnJKJMjH6oa8YdfSA0	-OrDI9g1ilBtLKLcJsYS	1	3	\N	2026-04-27 09:37:03	2026-04-27 10:05:25	2026-04-27 10:05:25	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-04-27 09:37:03	khan	3	2026-04-27	2027-04-27	99.00	de	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
85	Hunain	v7edoGTlDdKbTK4kVAsN8EnNkqc5OJzQCTQSNo3RVJ0=	\N	\N	\N	$2y$12$OYpWh95fYuEtedHjc20Lw.zeYvJX0uAcfTgrXZM.l7tZAqP/MUKhG			-OrbrdnwQA3I0vTmpsB1	1	3	\N	2026-05-02 08:46:58	2026-05-08 10:39:50	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-05-08 10:34:24	Dev	1	2026-05-02	2027-05-02	39.99	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
87	Hunain Ahmad.	Q1QG295AkMgcvZ1ZeK4Eebqzx1Nw29P9Z06g1quInko=	\N	\N	\N	$2y$12$CvCQ7P9CELVfTfHBqxtU6Obe.iggMM5qbGAW3f.JlZgFyqnXX.Bse			-OriCG46PQJVEPJSrGNc	1	3	\N	2026-05-03 14:19:07	2026-05-04 06:10:22	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-05-04 06:09:33	hunainahmad12345	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	1	\N	1	1	1	1
5	sooraj dev	eCZIF577/OJEBU61KcvSmDj1iCxg0LL/KxCPZwYQm8g=	\N	\N	\N	$2y$12$DboOZgpCvELfgwGUQlFDxOBa0j4TgYqzM0zRQ2U0vFHmvxKhpK70G	293|SbOhGU92Pj09dgOesabB15sHAkXtclZcZoc69f89694f7f3d	fcm_token	-OkTzoJ2f2wXphrVmD4e	1	3	\N	2026-02-02 15:36:11	2026-05-02 19:49:22	\N	Asia/Dubai	\N	\N	1770284746698466ca16410.webp	0	\N	0	0	android	1111	2026-05-02 13:03:11	sooraj.a2solution117	1	2026-02-04	2027-02-04	19.00	\N	wyN1m9yrvi827Lo7JabR+hmE1OrEch/Ohl5A/xTpUXI=	2026-02-09 06:08:32	\N	asdad	9.85550000	76.88550000	\N	0	177773038269f6034eb46e4.jpg	1	1	0	1
82	Roshan	qYcovPZjuFmFN8rHXsUFkw==	\N	\N	\N	$2y$12$NFsqeQkwmAXJ/gyOPIBMxeEXtsYgZWB1C1JgLZDXeCoaktao4m7kq			-OrT1BssmHhyOAiHy1mF	1	3	\N	2026-04-30 10:53:23	2026-04-30 12:45:41	\N	Asia/Calcutta	\N	\N	\N	0	\N	0	0	android	\N	2026-04-30 10:56:51	roshan12	1	2026-04-30	2027-04-30	19.00	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
83	ggg	Ym4N44xLph1xJRK08RNK2A==	44	klEAwX5NjadNh4dkpnqATA==	\N	$2y$12$3UjiUihN95VRVH8/3Cf29uG1pJCHnjw4BcldjizKmYD7/ykjdbE6m	\N	\N	\N	0	2	\N	2026-04-30 13:03:02	2026-04-30 13:03:03	\N	Asia/Dubai	\N	\N	177755418269f35306ac0a1.	0	\N	0	0	\N	\N	\N	hi	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
86	kl	jFtX1KJoi0iLgLAGuv8hDA==	\N	\N	\N	$2y$12$LtN2KPfPFxVlxWA6pcjGCuXEtH1Lh81D0D45hiYtQbmrNZ1f333lO			-OrdHo_-GoukHuN5ixSi	1	3	\N	2026-05-02 15:25:17	2026-05-02 16:03:15	\N	Asia/Karachi	\N	\N	\N	0	\N	0	0	android	\N	2026-05-02 15:25:17	klp	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
89	cgg	7pmdLweUxoYyP8dTTtQk+g==	44	FocXfNETU4+4tDa6F417zQ==	\N	$2y$12$gu2XuIpAPQnUwcYyd6pcrOVW/YavlS.I7eb6.BRU67sQ2Oxfh1q0y	\N	\N	\N	0	2	\N	2026-05-04 09:08:05	2026-05-04 09:08:05	\N	Asia/Dubai	\N	\N	177788568569f861f5a6607.	0	\N	0	0	\N	\N	\N	mc123	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
80	vendor	vvcR9Qnt4ODOuk8wnQtr7Df0LRjNJjx0SS7Ph7hKyBE=	971	Dfnb6FLCcAFR8PEi1vdM+w==	\N	$2y$12$vsQUrZkpkm1U9WNw33w7i.12VgqPGC5IRKVFu63/LQAK8dc2NQeOS			-OrSx7pBAvSfzCyTbq5E	1	2	\N	2026-04-30 10:29:16	2026-05-02 14:26:03	\N	Asia/Karachi	\N	\N	177766333769f4fd69f3229.jpg	0	\N	0	0	android	\N	2026-04-30 10:34:44	vendor	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
77	nas	pxVJuEzdqQK1kxSttiihbQ==	\N	\N	\N	$2y$12$R1XdqUgehFN8wue0OL1mo.NYJgaS1UAXxCpOhuBaH0xzZb4RUSbCS	282|t4DVOPvDM6mZd4J17wTel0jEGcsNykDzA4KjZrz1180f8505	fitnpaMURwSmZ4Lso5dDRO:APA91bEc_zgcv9KxVmz3Fco5qkBrBvGlXeK-VLY21OCeOsvkPs1LbRgkZIksebBW5CMvxVBVLIiEFGzHf06_4t6PjCL5535ifq_fFnDidAyrqxYwvWnonrc	-OrDQ8QEO57cyGVig48g	1	3	\N	2026-04-27 10:11:55	2026-05-02 14:43:29	\N	Asia/Karachi	\N	\N	177773300969f60d910343d.	0	\N	0	0	android	\N	2026-05-02 10:45:26	mine	3	2026-05-02	2027-05-02	99.99	\N	\N	\N	\N	\N	\N	\N	\N	0	177773282969f60cddd72a9.	1	1	1	1
66	anil008	X9YKL0E+ZAR0V9aQkdCFCw==	\N	\N	\N	$2y$12$2Wwje7Q6MI3QGplslX/QLuFlInNNGgGsRjfbES4eHq4vRVwEFFcBq	354|819EIERlVQB1lE2AZHM8HECrU1LQz5alEa8N11Rm510c0cdc	cLHx_pArQaa6L1DIJZ60Dt:APA91bEq7SfifMBHqkRYd8KqrT__oMxWQnKbm2DeQjBl8KzSrAkWsnsYDvB8GbBuwwaYj9P3no5I3IGHCAxf26C9F8In3s2EilbsoPsAA7n4RSr_m76i99I	-Olb0VzJaAIQvo4mJTXi	1	3	\N	2026-02-16 15:16:15	2026-05-06 14:54:19	\N	Asia/Calcutta	\N	\N	177763866769f49d0b58b9f.	0	\N	0	0	android	\N	2026-05-04 13:34:08	anil008	3	2026-02-16	2027-02-16	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	177789365769f881192780a.	1	1	1	1
78	Km	gs6fL4mCsgHRBsOtmnIPhg==	\N	\N	\N	$2y$12$pcw/XFhMHwG7njQD89EG9u2pE/QRbTQOWhzzCG9S.VFWaRzsW62KS			-OrDgQ1jHQ93ialF6g9I	1	3	\N	2026-04-27 11:27:23	2026-05-04 05:44:29	\N	Asia/Karachi	\N	\N	177771876669f5d5ee490fc.	0	\N	0	0	android	\N	2026-05-02 16:03:26	ko	2	2026-04-27	2027-04-27	99.00	\N	\N	\N	\N	\N	\N	\N	\N	0	177773532169f616999af9b.	1	1	1	1
88	cvbb	IjtXAy/yL0P09STRX0D81A==	44	qhk9WoKApCpV+ezvKR+63A==	\N	$2y$12$JZLZMKZcXxxrD0uKSrBA6ueoqe.Cir63V1PBh/L44ChyRPzjjXfa2	\N	\N	\N	1	2	\N	2026-05-04 03:43:44	2026-05-04 03:51:33	\N	Asia/Dubai	\N	\N	177786622469f815f096c32.	0	\N	0	0	\N	\N	\N	kfclondon1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
91	Mo Akram	UW54XXrayYA/cRwKgXowbA==	44	XSvzB0er+B1XNdZ5I+ykZg==	\N	$2y$12$ArN8pWsC4bWF8.EDP7hKFuvu7SpmOwjYcVgIHvP.wWzqAaFzK8Mta			-OrmxMw23w3RSkRckpW3	1	2	\N	2026-05-04 12:26:28	2026-05-04 12:41:07	\N	Europe/London	\N	\N	177789758869f890749389c.	0	\N	0	0	android	\N	2026-05-04 12:31:03	cavalier pizza	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
84	Anil	jI35gIxnHEE3MHaAifN5jbtnKJxM6mD3cBhkwW4Fk20=	\N	\N	\N	$2y$12$siCjNfGKuSWGAHy2RZx7HO8D7K6OAIpCrQe8EDUW4wtzVTO4Vaqs6			-OrbLVECtDU1e6A0xLIF	1	3	\N	2026-05-02 06:22:08	2026-05-04 11:40:29	\N	Europe/London	\N	\N	177781546569f74fa935366.	0	\N	0	0	android	\N	2026-05-04 11:38:49	anil0082	2	2026-05-02	2027-05-02	39.99	\N	\N	\N	\N	\N	\N	\N	\N	0	177781544469f74f94ee295.	1	1	1	1
4	Mike	r5vTmvZCE+Swu22xtTHsXQ==	44	QhCXwb7HsmY5iUOTex3T1w==	\N	$2y$12$SoWySCZy9DnpmSMZSSSW1OC21lqsFyDE/4nOGQHm9m8Af4kDdNKme	365|jz47mpLjQMlTq3RuyWYaPY1NhHcqlSfbwMZsacdIb9bf3a97	dVeKnk5hTz-YSANYXw-WsQ:APA91bE4xZLF7jgVLLQ5eUkQFV4LFFZjO9zlKtiYS57VRhv_vUAP-ScBVCF5gFN-AvaCbKr583HSkIilGxFF4_jZ6B9yi9cSnU7D6CEzNgATeI5tCTB8OKg	-Okbby5HJ5gpYG2PUJDK	1	2	\N	2026-02-01 06:19:54	2026-05-08 10:45:22	\N	Asia/Karachi	\N	\N	177771928769f5d7f7a775d.png	0	\N	0	0	android	\N	2026-05-08 10:45:11	kfclondon	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	0	\N	1	1	1	1
92	abbie	pHkwHMMmh4Pg9tIebMTM7w==	\N	\N	\N	$2y$12$l6fq/Q15j0vZdyEqGFkQjeDTdjF2KSICE4vzgPPSUNQKb5Jzb8Yl2			-Ormxw_gL-k3ut7K1DaR	1	4	\N	2026-05-04 12:29:51	2026-05-04 12:30:46	\N	Europe/London	\N	\N	\N	0	\N	0	0	android	\N	2026-05-04 12:30:17	abbie	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	91	0	\N	1	1	1	1
90	Ajaz Aslam	+t1cbA7CkIqOBUILUQEGaw==	\N	\N	\N	$2y$12$NVHAra46Qp0tQtd0xH5vle5Wls3XRkvZC2bjSFl2cDDT/aFHvCsvm			-OrmmqVgeWiE7EZAsNvt	1	3	\N	2026-05-04 11:41:49	2026-05-06 19:19:13	\N	Europe/London	\N	\N	177789505769f88691933c1.	0	\N	0	0	android	\N	2026-05-06 16:23:25	a.aslam	3	2026-05-04	2027-05-04	69.99	\N	\N	\N	\N	\N	\N	\N	\N	0	177789503669f8867c81935.	1	1	1	1
93	Saira Hussain	Yc20IP13zU0nAP7+eww2bJNdyd9oaZSkDqogZoesGvc=	\N	\N	\N	$2y$12$9T9SzBBfeVrlfaKHmLYvFeEylKpnjGPP8vcyc4yOFDzJosIfaHbK6	355|zm8782b0X4w1r7eRjmTFRz0caBOTwPsii1ea4dsK5e6e8fab	cWD55PFySyivzJyWxaGPNM:APA91bFw1o7-fbYLa79Qu3Fk2IZiV5yaF0CAFb-A0WK5rzBr2PeJNjOKdEm1A_xUMkGc6TLyhe8RZY88istVwSRx6kANwtg4iJX7M-AScvH73I30cS-7SS8	-OroUSLBplJgYJ-3Dzg4	1	3	\N	2026-05-04 19:36:19	2026-05-06 20:42:18	\N	Europe/London	\N	\N	\N	0	\N	0	0	android	\N	2026-05-04 19:36:19	saira.aslam.hussain	3	2026-05-04	2027-05-04	69.99	\N	\N	\N	\N	\N	\N	\N	\N	1	\N	1	1	1	1
\.


--
-- Data for Name: vendor_branches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_branches (id, vendor_detail_id, name, address, latitude, longitude, status, created_by, updated_by, created_at, updated_at, deleted_at) FROM stdin;
2	2	dubai	Dubai Mall - Dubai - United Arab Emirates	25.19722950	55.27974700	1	1	\N	2026-02-03 04:38:27	2026-02-03 04:38:27	\N
7	4	Daventry	5P37+VR Daventry, UK	52.15465206	-1.28547054	1	1	\N	2026-02-08 15:07:18	2026-02-08 15:07:18	\N
6	4	London	126 Talbot Rd, London W11 1JA, UK	51.51622905	-0.20444072	1	1	1	2026-02-08 14:42:26	2026-02-08 15:07:46	\N
5	4	White Chapel	220 Commercial Rd, London E1 2JT, UK	51.51470400	-0.05944157	1	1	1	2026-02-08 14:41:40	2026-02-08 15:08:21	\N
8	5	Tyburnia	8 Norfolk Square, Tyburnia, London W2 1RS, UK	51.51567135	-0.17411156	1	1	\N	2026-02-08 15:10:28	2026-02-08 15:10:28	\N
9	5	Notting Hill	1 Bartle Rd, London W11 1RF, UK	51.51612222	-0.21336711	1	1	\N	2026-02-08 15:12:02	2026-02-08 15:12:02	\N
10	5	College Park	97 Scrubs Ln, London NW10 6QU, UK	51.52764943	-0.23569107	1	1	\N	2026-02-08 15:14:11	2026-02-08 15:14:11	\N
11	13	Heathrow Airport	ibis London Heathrow Airport, Bath Road, London, UK	51.48127110	-0.43068920	1	1	\N	2026-02-14 07:06:21	2026-02-14 07:06:21	\N
12	3	Thiruvananthapuram	Trivandrum, Kerala, India	8.52413910	76.93663760	1	1	\N	2026-02-14 07:45:27	2026-02-14 07:45:27	\N
13	23	244 Uxbridge Rd	244 Uxbridge Road, London W12 7JA, England, UK	51.50601050	-0.22841040	1	1	\N	2026-02-15 15:12:07	2026-02-15 15:12:07	\N
3	1	Ormeau Avenue	Clayton Hotel Belfast, Ormeau Avenue, Belfast, UK	54.59302460	-5.93073590	1	1	1	2026-02-03 04:38:57	2026-02-16 14:24:44	\N
16	26	Uxbridge Road	Baskin Robbins, Uxbridge Road, Pinner, UK	51.60799650	-0.37273120	1	1	\N	2026-02-16 15:43:05	2026-02-16 15:43:05	\N
15	26	Station Rd, Harrow HA1 2TB, UK	Unit-7 Station Rd, Harrow HA1 2TB, UK	51.58230076	-0.33258988	1	1	1	2026-02-16 15:42:22	2026-02-16 16:30:36	\N
17	1	Clayton Hotel Leeds	Clayton Hotel, City Walk, Sweet Street, Holbeck, Leeds, UK	53.78847290	-1.54695740	1	1	\N	2026-02-16 16:37:21	2026-02-16 16:37:21	\N
18	27	Greenford Walk	95 Roworth Rd, Middlesbrough TS3 9PL, UK	54.55814364	-1.17781630	1	1	\N	2026-02-16 16:54:02	2026-02-16 16:54:02	\N
19	27	Meriden Cl, Southport	4 Meriden Cl, Southport PR8 2SN, UK	53.60038617	-3.04981460	1	1	\N	2026-02-16 16:55:09	2026-02-16 16:55:09	\N
20	28	London Marriott Hotel Maida Vale	London Marriott Hotel Maida Vale, London, UK	51.53570520	-0.19025850	1	1	\N	2026-02-16 17:56:43	2026-02-16 17:56:43	\N
21	28	London Marriott Hotel Grosvenor Square	Rican Securities Ltd, 1 Tenterden St, London W1S 1TA, UK	51.51389227	-0.14541964	1	1	1	2026-02-16 17:57:36	2026-02-16 17:57:57	\N
22	29	Pure Medical Spa	16 Justice Mill Ln, Aberdeen AB11 6EP, UK	57.14276059	-2.10989955	1	1	\N	2026-02-16 18:27:53	2026-02-16 18:27:53	\N
1	3	Leicester Square	KFC London - Leicester Square, Charing Cross Rd, London, UK	51.51161160	-0.12854950	1	1	1	2026-02-02 15:30:42	2026-02-16 18:30:57	\N
4	3	Waterloo	KFC London - Waterloo, Mepham Street, London, UK	51.50415210	-0.11362780	1	1	1	2026-02-03 07:57:09	2026-02-16 18:31:40	\N
14	3	Baker Street	KFC London - Baker Street, Baker Street, London, UK	51.52169720	-0.15715080	1	1	1	2026-02-16 10:29:06	2026-02-16 18:32:19	\N
23	30	London Stansted Airport	London Stansted Airport (STN), Bassingbourn Road, Stansted, UK	51.88637470	0.24131580	1	1	\N	2026-02-16 19:11:43	2026-02-16 19:11:43	\N
24	32	UAE Branch	United Arab Emirates	25.20806163	55.27251661	1	1	\N	2026-05-02 09:35:09	2026-05-02 09:35:09	\N
25	30	United Arab	United Arab	25.20635317	55.27182997	1	1	\N	2026-05-02 10:15:48	2026-05-02 10:15:48	\N
26	34	Thodupuzha	Thodupuzha, Kerala, India	9.89593390	76.71840610	1	1	\N	2026-05-04 03:52:33	2026-05-04 03:52:33	\N
27	34	Thiruvananthapuram	GX53+PJ9, Napier Museum Rd, Kanaka Nagar, Nanthancodu, Thiruvananthapuram, Kerala 695033, India	8.50919948	76.95449038	1	1	\N	2026-05-04 03:53:03	2026-05-04 03:53:03	\N
\.


--
-- Data for Name: vendor_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_categories (id, vendor_detail_id, category_id, created_at, updated_at) FROM stdin;
1	1	5	2026-01-31 09:24:09	2026-01-31 09:24:09
2	2	4	2026-01-31 10:45:19	2026-01-31 10:45:19
3	2	5	2026-01-31 10:45:19	2026-01-31 10:45:19
4	2	6	2026-01-31 10:45:19	2026-01-31 10:45:19
5	3	4	2026-02-01 06:19:54	2026-02-01 06:19:54
7	4	11	2026-02-08 14:21:51	2026-02-08 14:21:51
8	5	8	2026-02-08 14:33:52	2026-02-08 14:33:52
11	7	4	2026-02-09 07:13:37	2026-02-09 07:13:37
12	7	5	2026-02-09 07:13:37	2026-02-09 07:13:37
13	8	4	2026-02-09 07:25:29	2026-02-09 07:25:29
14	8	5	2026-02-09 07:25:29	2026-02-09 07:25:29
15	9	4	2026-02-09 07:28:56	2026-02-09 07:28:56
16	9	5	2026-02-09 07:28:56	2026-02-09 07:28:56
17	10	4	2026-02-09 07:41:13	2026-02-09 07:41:13
18	10	5	2026-02-09 07:41:13	2026-02-09 07:41:13
19	11	4	2026-02-09 07:45:40	2026-02-09 07:45:40
20	11	5	2026-02-09 07:45:40	2026-02-09 07:45:40
21	12	4	2026-02-09 08:05:45	2026-02-09 08:05:45
22	12	5	2026-02-09 08:05:45	2026-02-09 08:05:45
23	13	11	2026-02-09 15:26:54	2026-02-09 15:26:54
24	14	4	2026-02-11 04:59:48	2026-02-11 04:59:48
25	15	4	2026-02-11 11:17:44	2026-02-11 11:17:44
26	16	4	2026-02-11 11:24:18	2026-02-11 11:24:18
27	17	4	2026-02-11 12:03:12	2026-02-11 12:03:12
28	18	4	2026-02-11 16:24:45	2026-02-11 16:24:45
29	19	4	2026-02-12 04:47:38	2026-02-12 04:47:38
30	19	5	2026-02-12 04:47:38	2026-02-12 04:47:38
31	20	4	2026-02-12 11:48:36	2026-02-12 11:48:36
32	21	4	2026-02-12 12:06:41	2026-02-12 12:06:41
33	22	8	2026-02-13 03:05:33	2026-02-13 03:05:33
34	23	4	2026-02-15 14:57:10	2026-02-15 14:57:10
35	24	4	2026-02-16 10:38:42	2026-02-16 10:38:42
36	25	4	2026-02-16 11:38:28	2026-02-16 11:38:28
37	25	5	2026-02-16 11:38:28	2026-02-16 11:38:28
38	26	4	2026-02-16 15:36:56	2026-02-16 15:36:56
39	27	7	2026-02-16 16:50:16	2026-02-16 16:50:16
40	28	9	2026-02-16 17:51:15	2026-02-16 17:51:15
41	29	10	2026-02-16 18:21:23	2026-02-16 18:21:23
43	31	5	2026-04-29 12:25:00	2026-04-29 12:25:00
45	32	9	2026-04-30 10:39:08	2026-04-30 10:39:08
46	33	4	2026-04-30 13:03:03	2026-04-30 13:03:03
47	30	11	2026-05-01 09:38:03	2026-05-01 09:38:03
48	34	4	2026-05-04 03:43:44	2026-05-04 03:43:44
49	35	4	2026-05-04 09:08:05	2026-05-04 09:08:05
50	36	4	2026-05-04 12:26:28	2026-05-04 12:26:28
\.


--
-- Data for Name: vendor_details; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_details (id, user_id, business_name, business_description, business_type_id, vat_number, contact_person_role, address, website, social_media_links, food_hygiene_rating, documents, status, created_by, updated_by, deleted_at, created_at, updated_at, logo, banner, food_hygiene_rating_id, need_for_approval, facebook_url, instagram_url, linkedin_url, country_id, company_registration_number, tax_id, pricing_service_catalogue, certificate_of_incorporation, proof_of_business_address, government_photo_id, food_hygiene_certificate, public_liability_insurance, trade_license, halal_certification) FROM stdin;
7	23	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-09 07:13:37	2026-02-09 07:13:37	17706212176989892181662.png	177062121769898921b9b71.jpg	1	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
8	24	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-09 07:25:29	2026-02-09 07:25:29	177062192869898be8dc5b0.png	177062192969898be90f5ad.jpg	1	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
9	25	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-09 07:28:56	2026-02-09 07:28:56	\N	\N	1	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
10	26	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-09 07:41:13	2026-02-09 07:41:13	\N	\N	1	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
4	20	Pure Serenity Spa	Pure Serenity Spa is more than just a massage destination—it’s a sanctuary for your well-being. Expert therapists provide personalized care tailored to your individual needs. Whether you’re seeking relief from stress, tension, or chronic discomfort,	3	\N	Manager	3, Wren House, 334a Creek Rd, London SE10 9SW, United Kingdom	\N	\N	1	\N	1	1	1	\N	2026-02-08 14:21:50	2026-02-08 15:39:52	177056051069889bfeda208.png	177056069469889cb6801ab.jpg	\N	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
11	27	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-09 07:45:40	2026-02-09 07:45:40	\N	\N	1	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
12	28	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-09 08:05:45	2026-02-09 09:08:04	17706280836989a3f3c6a51.jpg	17706280846989a3f402255.jpg	1	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
13	33	Ibis	In the heart of Kensington, this elegant Victorian hotel features stylish rooms with free Wi-Fi. Gloucester Road Underground Station is just 200 metres away.\r\n\r\nThe bright and airy bedrooms at ibis Styles London Gloucester Road each have a luxurious private bathroom with free toiletries. All rooms have a flat-screen plasma TV, a work desk and air conditioning.	4	45DFBDFG	Manager	110-112 Cromwell Road, Kensington and Chelsea, London, SW7 4ES, United Kingdom	\N	\N	\N	\N	1	1	1	\N	2026-02-09 15:26:54	2026-02-10 11:27:01	17706508146989fcbe0c759.jfif	17706508146989fcbe12a44.jpg	2	0	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
14	35	test	test	4	323232	ceo	Dubai	\N	\N	\N	\N	0	\N	\N	\N	2026-02-11 04:59:48	2026-02-11 04:59:48	1770785988698c0cc44ff7f.	1770785988698c0cc47d6d6.	2	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
15	36	test	test	4	2324	ceo	Dubai	\N	\N	\N	\N	0	\N	\N	\N	2026-02-11 11:17:44	2026-02-11 11:17:44	1770808664698c655894df9.	1770808664698c6558b859f.	2	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
16	37	test	test	4	23424	ceo	test	\N	\N	\N	\N	0	\N	\N	\N	2026-02-11 11:24:18	2026-02-11 11:24:18	1770809058698c66e2b7b0d.	1770809058698c66e2e4b02.	2	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
17	38	test	test	4	test	Ceo	Dubai	\N	\N	\N	\N	0	\N	\N	\N	2026-02-11 12:03:12	2026-02-11 12:03:12	1770811391698c6fffda666.	1770811392698c70000cdc3.	2	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
19	40	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-12 04:47:38	2026-02-12 04:47:38	1770871657698d5b69ad269.jpg	1770871657698d5b69e0f39.jpg	1	1	\N	\N	\N	230	Compnay Reg no	\N	1770871657698d5b69e7e5f_pricing_service_catalogue.png	1770871657698d5b69ef7a4_certificate_of_incorporation.jpg	1770871658698d5b6a03cb9_proof_of_business_address.webp	1770871658698d5b6a0c3fa_government_photo_id.webp	1770871658698d5b6a12bf9_food_hygiene_certificate.jpg	1770871658698d5b6a1a14f_public_liability_insurance.webp	1770871658698d5b6a238e6_trade_license.png	1770871658698d5b6a2b607_halal_certification.png
20	42	test	test	4	\N	ceo	Dubai	\N	\N	\N	\N	0	\N	\N	\N	2026-02-12 11:48:36	2026-02-12 11:48:36	1770896916698dbe1408ada.	1770896916698dbe142ff4e.	2	1	\N	\N	\N	1	\N	\N	1770896916698dbe14361d3_pricing_service_catalogue.jpg	1770896916698dbe143e877_certificate_of_incorporation.jpg	\N	1770896916698dbe14465bf_government_photo_id.jpg	1770896916698dbe144df08_food_hygiene_certificate.jpg	\N	\N	\N
2	3	glowup	desc	2	va	aa	address	\N	\N	\N	\N	0	1	1	\N	2026-01-31 10:45:19	2026-02-16 13:37:11	17701085136981b66118f63.webp	17701085136981b6611ff8b.jpg	\N	1	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
1	2	Clayton Hotel	Hotels Near The Aviva Stadium — Book Your Stay With Clayton Hotels Near The Aviva Stadium, With Convenient Transport Links. Join Us At Clayton Hotels For The 6 Nations. Find Hotels Near The Aviva Stadium Here.	1	vat	ceo	address	\N	\N	1	\N	1	1	1	\N	2026-01-31 09:24:08	2026-02-16 14:21:29	1771251689699327e983f0b.jfif	1771251689699327e98a9d8.jfif	\N	0	\N	\N	\N	230	5SDFSFAf	\N	1771251689699327e992937_pricing_service_catalogue.pdf	1771251689699327e999861_certificate_of_incorporation.pdf	1771251689699327e99f3eb_proof_of_business_address.pdf	1771251689699327e9a53e1_government_photo_id.pdf	1771251689699327e9ab93e_food_hygiene_certificate.pdf	1771251689699327e9b1faa_public_liability_insurance.pdf	1771251689699327e9b7f99_trade_license.pdf	1771251689699327e9be521_halal_certification.pdf
18	39	Navis Ofders	y u complete ✅✅✅✅✅ the same person who is the same person who is yyyyyyyyy to see you the best for the same in the evening and	3	GHen37484	manager	London uk	https://online.kfc.co.in	\N	\N	\N	1	\N	\N	\N	2026-02-11 16:24:45	2026-05-02 08:28:33	1770827085698cad4d59b02.	1770827085698cad4d93997.	2	0	https://facebook.com	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N	\N
22	47	Store	ukstore the same person who is the same person who is the same person who is the same person who is the	1	\N	owner	london	\N	\N	\N	\N	0	\N	\N	\N	2026-02-13 03:05:33	2026-04-19 18:51:11	1770951932698e94fca62b1.	1770951932698e94fcd0bce.	\N	0	\N	\N	\N	230	\N	\N	1770951932698e94fcde2c1_pricing_service_catalogue.jpg	1770951932698e94fced024_certificate_of_incorporation.jpg	\N	1770951933698e94fd02a21_government_photo_id.jpg	\N	\N	\N	\N
23	57	Dominoz	Domino's Pizza is a pizza restaurant chain founded in the United States. It is the biggest pizza company in the United States. "Domino's" menu has pizza, pasta, oven-baked sandwiches, chicken wings, boneless chicken, salads, breadsticks, cheesesticks, and a variety of desserts.	4	\N	Manager	London, United Kingdom	\N	\N	\N	\N	1	\N	\N	\N	2026-02-15 14:57:10	2026-05-02 08:31:57	17711674306991dec64afe7.	17711674306991dec677dd5.	\N	0	\N	\N	\N	230	\N	\N	17711674306991dec680f77_pricing_service_catalogue.jpg	17711674306991dec6896f3_certificate_of_incorporation.jpg	\N	17711674306991dec691e39_government_photo_id.jpg	\N	\N	\N	\N
25	63	Business Name	description	1	vat number	ceo	address	https://facebook.com	\N	\N	\N	0	\N	\N	\N	2026-02-16 11:38:28	2026-02-16 11:54:34	1771241907699301b3caeda.jpg	1771241908699301b42026c.jpg	1	0	\N	\N	\N	230	Compnay Reg no	\N	\N	\N	1771241908699301b42765a_proof_of_business_address.jpg	\N	\N	\N	\N	\N
29	71	Pure Medical Spa	Step into Pure Medical Spa and experience tailored treatments for your unique aesthetic needs. With four convenient locations in the Chicagoland area, including Chicago, Skokie, Oakbrook, and Roscoe Village, achieving your beauty goals has never been easier. Our licensed professionals provide top-notch care, specializing in laser hair removal, skin rejuvenation,	1	\N	Mnager	London, UK	\N	\N	\N	\N	1	1	\N	\N	2026-02-16 18:21:23	2026-02-16 18:21:23	177126608369936023a747e.jfif	177126608369936023ad982.webp	\N	0	\N	\N	\N	230	SDGSDG35236	\N	177126608369936023b6aa0_pricing_service_catalogue.pdf	177126608369936023bde35_certificate_of_incorporation.pdf	177126608369936023c42f7_proof_of_business_address.pdf	177126608369936023cb981_government_photo_id.pdf	\N	\N	\N	\N
21	43	test	test	4	\N	ceo	Dubai	\N	\N	\N	\N	0	\N	\N	\N	2026-02-12 12:06:41	2026-04-19 18:45:56	1770898000698dc250cc468.	1770898001698dc25101e5a.	2	0	\N	\N	\N	2	\N	\N	1770898001698dc2510765f_pricing_service_catalogue.jpg	1770898001698dc2510d129_certificate_of_incorporation.jpg	\N	1770898001698dc25112e2a_government_photo_id.jpg	1770898001698dc2511a0d5_food_hygiene_certificate.jpg	\N	\N	\N
24	62	Hamid	hello	4	\N	Owner	Hajan	\N	\N	\N	\N	0	\N	\N	\N	2026-02-16 10:38:42	2026-04-19 18:51:14	17712383216992f3b1a1fd1.	17712383216992f3b1ca9a8.	\N	0	\N	\N	\N	98	\N	\N	17712383216992f3b1d7095_pricing_service_catalogue.jpg	17712383216992f3b1e913c_certificate_of_incorporation.jpg	\N	17712383226992f3b200062_government_photo_id.jpg	17712383226992f3b20ba66_food_hygiene_certificate.jpg	17712383226992f3b216c08_public_liability_insurance.jpg	17712383226992f3b22a5bb_trade_license.jpg	17712383226992f3b234a0a_halal_certification.jpg
31	79	jhhvcc	bbxbzhhxgxh	1	\N	Owner	nzbxbxvvxbxbx	\N	\N	\N	\N	0	\N	\N	\N	2026-04-29 12:25:00	2026-04-29 12:25:00	177746549869f1f89a3b6ac.	177746549869f1f89ae0471.	\N	1	\N	\N	\N	1	\N	\N	177746549969f1f89b337dd_pricing_service_catalogue.jpg	177746549969f1f89b5f18f_certificate_of_incorporation.jpg	177746549969f1f89b74c41_proof_of_business_address.jpg	177746549969f1f89b9d0ab_government_photo_id.jpg	177746549969f1f89bb6e5d_food_hygiene_certificate.jpg	177746549969f1f89bdec07_public_liability_insurance.jpg	177746550069f1f89c138d6_trade_license.jpg	177746550069f1f89c3ded7_halal_certification.jpg
33	83	hehd	t shirt t shirt t shirt t shirt	1	\N	hhh	geyeue	www.yu.com	\N	\N	\N	0	\N	\N	\N	2026-04-30 13:03:03	2026-04-30 13:03:03	177755418269f35306ac0a1.	177755418369f3530740424.	\N	1	\N	\N	\N	1	\N	\N	177755418369f3530783e48_pricing_service_catalogue.pdf	177755418369f3530798ff9_certificate_of_incorporation.pdf	177755418369f35307ae1f7_proof_of_business_address.pdf	177755418369f35307c29bd_government_photo_id.jpg	\N	\N	\N	\N
27	69	Car Guys	We provide all kind of custom services for your vehicle:• Window Tinting• Car Wraps• Rim Coating/pp• Caliper Coating/Installation• Chrome Delete• Taillight/Headlight Tinting Let us know if you have a special request so we can accommodate	3	\N	mnager	Greenford, United Kingdom	\N	\N	\N	\N	1	1	1	\N	2026-02-16 16:50:16	2026-05-01 13:30:56	177764225669f4ab102a319.jpg	177764225669f4ab103121e.jpg	\N	0	\N	\N	\N	230	KH790	\N	177126061669934ac81e6c5_pricing_service_catalogue.pdf	177126061669934ac8258a9_certificate_of_incorporation.pdf	177126061669934ac82d113_proof_of_business_address.pdf	177126061669934ac83457d_government_photo_id.pdf	\N	\N	\N	\N
26	67	Baskin Robins	baskin robins	4	\N	manager	London	\N	\N	\N	\N	1	\N	1	\N	2026-02-16 15:36:56	2026-05-01 13:54:46	177764368669f4b0a69aef2.jpg	177764368669f4b0a6a1260.jpg	\N	0	\N	\N	\N	230	3rdgsdgsg	\N	1771256216699339984f5e1_pricing_service_catalogue.jpg	17712562166993399858d0e_certificate_of_incorporation.jpg	17712562166993399861e3f_proof_of_business_address.jpg	1771256216699339986c72c_government_photo_id.jpg	177125621669933998752b5_food_hygiene_certificate.jpg	1771256216699339988077b_public_liability_insurance.jpg	17712562166993399898aea_trade_license.jpg	177125621669933998a3bc0_halal_certification.jpg
28	70	Marriot Hotel	Fort Lauderdale has been called the “Venice of America,” thanks to the intricate canal system that crisscrosses town. These waterways buoy the city’s yachting scene—100 area marinas and boatyards house some 42,000 pleasure crafts.	1	\N	Owner	London, UK	\N	\N	\N	\N	1	1	1	\N	2026-02-16 17:51:15	2026-05-01 14:06:55	177764441569f4b37fcfa58.jpg	177764441569f4b37fd6a08.jpg	\N	0	\N	\N	\N	230	SERR34366	\N	1771264275699359131ab54_pricing_service_catalogue.pdf	17712642756993591321d1b_certificate_of_incorporation.pdf	1771264275699359132b228_proof_of_business_address.pdf	177126427569935913321d2_government_photo_id.pdf	\N	\N	\N	\N
32	80	vendor	I want to increase my business	1	\N	position	UAE	https://project2.dxtserver.com	\N	\N	\N	1	\N	80	\N	2026-04-30 10:29:17	2026-05-01 19:22:18	177766333869f4fd6a2025d.jpg	177754495769f32efd0c783.	\N	0	\N	\N	\N	229	\N	13231434	177754495769f32efd23ee6_pricing_service_catalogue.jpg	177754495769f32efd3a8e6_certificate_of_incorporation.jpg	177754495769f32efd51c56_proof_of_business_address.jpg	177754495769f32efd68c4f_government_photo_id.jpg	177754522869f3300c1dc33_food_hygiene_certificate.jpg	177754522869f3300c85326_public_liability_insurance.jpg	177754522869f3300c9a923_trade_license.jpg	177754522869f3300caf601_halal_certification.png
5	21	The Peel	We have been made aware of fraudulent activity conducted by a company trading as Peel Finance (UK) Limited, purportedly offering investment to third parties. Please note that neither the Peel Group or any of its directors participate in such investment schemes. If you are approached in this respect, we recommend that you formally check with us as to the validity of your activity.	4	\N	Operation Manager	Peel Retail and Leisure Group UK Limited Venus Building, 1 Old Park Lane, TraffordCity, Manchester, M41 7HA	\N	\N	\N	\N	1	1	1	\N	2026-02-08 14:33:52	2026-05-01 13:12:01	177764112169f4a6a166297.png	177764112169f4a6a16bed5.jpg	2	0	\N	\N	\N	230	345sgsdgs	\N	177764112169f4a6a17301a_pricing_service_catalogue.png	177764112169f4a6a178c3c_certificate_of_incorporation.png	177764112169f4a6a17e87d_proof_of_business_address.png	177764112169f4a6a185c0b_government_photo_id.png	\N	\N	\N	\N
3	4	KFC	It all started with Colonel Harland Sanders creating a finger lickin’ good recipe more than 75 years ago. A list of secret herbs and spices scratched out on the back of his kitchen door, that continues to be followed across 145 countries, with more than 800,000 team members breading and freshly preparing bucket after bucket of our signature Hot & Crispy chicken. The Colonel’s Secret Recipe continues to be as guarded; and our commitment towards Food, People and Planet remains as steadfast. With a new KFC restaurant opening every 6 hours, we power on to serve the World’s Tastiest Chicken!	1	4634gsdget	Manager	London, KFC	\N	\N	3	\N	1	1	1	\N	2026-02-01 06:19:54	2026-05-03 14:18:23	177771928769f5d7f7c7702.png	177774915369f64ca1509f7.jpg	\N	0	\N	\N	\N	230	ASD45325	\N	177781790369f7592f17f27_pricing_service_catalogue.pdf	1771209660699283bc09924_certificate_of_incorporation.pdf	1771209660699283bc1120a_proof_of_business_address.pdf	1771209660699283bc17bbb_government_photo_id.pdf	1771209660699283bc1f598_food_hygiene_certificate.pdf	1771209660699283bc27f5b_public_liability_insurance.pdf	1771209660699283bc2ed54_trade_license.pdf	1771209660699283bc36133_halal_certification.pdf
30	72	My Goodness	My Goodness was established in 2015 by Dónal and Virginia O’Gara. My Goodness is an award-winning ethical health focused business that specialises in vegan, raw, sugar free, gluten free and fermented probiotic products.	1	\N	Manager	\N	\N	\N	\N	\N	1	1	1	\N	2026-02-16 19:09:16	2026-05-02 10:35:29	177764795869f4c156c468b.png	177764795869f4c156cc933.jpg	\N	0	\N	\N	\N	230	JHFJ5858	\N	177771812869f5d370dd4ad_pricing_service_catalogue.pdf	177126895669936b5c98a42_certificate_of_incorporation.pdf	177126895669936b5c9f94c_proof_of_business_address.pdf	177126895669936b5ca62d9_government_photo_id.pdf	177126895669936b5caca23_food_hygiene_certificate.pdf	177126895669936b5cb3b7c_public_liability_insurance.pdf	177126895669936b5cba69f_trade_license.pdf	177126895669936b5cc1891_halal_certification.pdf
34	88	kfc	gbbn	2	\N	manager	fgggghh	\N	\N	\N	\N	1	\N	\N	\N	2026-05-04 03:43:44	2026-05-04 03:51:33	177786622469f815f096c32.	177786622469f815f0bd3c6.	\N	0	\N	\N	\N	230	\N	\N	177786622469f815f0c5f14_pricing_service_catalogue.pdf	177786622469f815f0cbaf1_certificate_of_incorporation.pdf	177786622469f815f0d3490_proof_of_business_address.pdf	177786622469f815f0da011_government_photo_id.pdf	\N	\N	\N	\N
35	89	mac donald	fffg	4	\N	ghh	ffgggg	https://www.kfc.com/	\N	\N	\N	0	\N	\N	\N	2026-05-04 09:08:05	2026-05-04 09:08:05	177788568569f861f5a6607.	177788568569f861f5c5bd3.	\N	1	\N	\N	\N	230	\N	\N	177788568569f861f5cbd64_pricing_service_catalogue.pdf	177788568569f861f5d0d59_certificate_of_incorporation.pdf	177788568569f861f5d6514_proof_of_business_address.pdf	177788568569f861f5db6e4_government_photo_id.pdf	\N	\N	\N	\N
36	91	Cavalier Pizza	best pizzas around	4	\N	Owner	Unit 10 barnfield business centre, Brunswick Street, Nelson, BB9 0HT	https://www.cavaliertaxis.co.uk/	\N	\N	\N	1	\N	\N	\N	2026-05-04 12:26:28	2026-05-04 12:27:02	177789758869f890749389c.	177789758869f89074bc066.	\N	0	\N	\N	\N	230	\N	\N	177789758869f89074cbde0_pricing_service_catalogue.jpg	177789758869f89074d50f7_certificate_of_incorporation.jpg	177789758869f89074dd344_proof_of_business_address.jpg	177789758869f89074e548e_government_photo_id.jpg	\N	\N	\N	\N
\.


--
-- Data for Name: vendor_documents; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_documents (id, vendor_detail_id, title, file_path, created_at, updated_at) FROM stdin;
4	4	ISO	vendor_docs/Ketfskc5p5hsPxDsXLi9CAYDDjiXk4F61HcSVsAi.pdf	2026-02-08 14:21:50	2026-02-08 14:21:50
5	4	Trade license	vendor_docs/VHB9fxUOqArh7qfc82Z0ObwpBc2V3dX4UfvWMSaJ.pdf	2026-02-08 14:21:51	2026-02-08 14:21:51
8	12	fssai	17706280846989a3f40e6cb.png	2026-02-09 09:08:04	2026-02-09 09:08:04
9	13	trade license	vendor_docs/JGXiPuxkku1MwQWkUCPnKSGTS0gL6Sr8vP3j4YoI.pdf	2026-02-09 15:26:54	2026-02-09 15:26:54
10	15	test	1770808664698c6558c1ca9.jpg	2026-02-11 11:17:44	2026-02-11 11:17:44
11	16	abc	1770809058698c66e2ef047.jpg	2026-02-11 11:24:19	2026-02-11 11:24:19
12	17	test	1770811392698c7000167a9.jpg	2026-02-11 12:03:12	2026-02-11 12:03:12
13	18	trade licence	1770827085698cad4d9e519.pdf	2026-02-11 16:24:45	2026-02-11 16:24:45
14	18	iso	1770827085698cad4da5131.pdf	2026-02-11 16:24:45	2026-02-11 16:24:45
\.


--
-- Data for Name: vendor_opening_hours; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vendor_opening_hours (id, vendor_detail_id, user_id, day, start_time, end_time, is_closed, created_at, updated_at) FROM stdin;
100	7	23	sunday	\N	\N	t	2026-02-09 07:13:37	2026-02-09 07:13:37
101	7	23	monday	09:00:00	23:00:00	f	2026-02-09 07:13:37	2026-02-09 07:13:37
102	7	23	tuesday	\N	\N	t	2026-02-09 07:13:37	2026-02-09 07:13:37
103	7	23	wednesday	\N	\N	t	2026-02-09 07:13:37	2026-02-09 07:13:37
104	7	23	thursday	\N	\N	t	2026-02-09 07:13:37	2026-02-09 07:13:37
105	7	23	friday	\N	\N	t	2026-02-09 07:13:37	2026-02-09 07:13:37
106	7	23	saturday	09:00:00	17:00:00	f	2026-02-09 07:13:37	2026-02-09 07:13:37
107	8	24	sunday	\N	\N	t	2026-02-09 07:25:29	2026-02-09 07:25:29
108	8	24	monday	09:00:00	23:00:00	f	2026-02-09 07:25:29	2026-02-09 07:25:29
109	8	24	tuesday	\N	\N	t	2026-02-09 07:25:29	2026-02-09 07:25:29
110	8	24	wednesday	\N	\N	t	2026-02-09 07:25:29	2026-02-09 07:25:29
111	8	24	thursday	\N	\N	t	2026-02-09 07:25:29	2026-02-09 07:25:29
112	8	24	friday	\N	\N	t	2026-02-09 07:25:29	2026-02-09 07:25:29
113	8	24	saturday	09:00:00	17:00:00	f	2026-02-09 07:25:29	2026-02-09 07:25:29
29	2	3	Mon	09:00:00	17:00:00	f	2026-02-03 08:48:33	2026-02-03 08:48:33
30	2	3	Tue	09:00:00	17:00:00	f	2026-02-03 08:48:33	2026-02-03 08:48:33
31	2	3	Wed	09:00:00	17:00:00	f	2026-02-03 08:48:33	2026-02-03 08:48:33
32	2	3	Thu	09:00:00	17:00:00	f	2026-02-03 08:48:33	2026-02-03 08:48:33
33	2	3	Fri	\N	\N	t	2026-02-03 08:48:33	2026-02-03 08:48:33
34	2	3	Sat	\N	\N	t	2026-02-03 08:48:33	2026-02-03 08:48:33
35	2	3	Sun	09:00:00	17:00:00	f	2026-02-03 08:48:33	2026-02-03 08:48:33
114	9	25	sunday	\N	\N	t	2026-02-09 07:28:56	2026-02-09 07:28:56
115	9	25	monday	09:00:00	23:00:00	f	2026-02-09 07:28:56	2026-02-09 07:28:56
116	9	25	tuesday	\N	\N	t	2026-02-09 07:28:56	2026-02-09 07:28:56
117	9	25	wednesday	\N	\N	t	2026-02-09 07:28:56	2026-02-09 07:28:56
118	9	25	thursday	\N	\N	t	2026-02-09 07:28:56	2026-02-09 07:28:56
119	9	25	friday	\N	\N	t	2026-02-09 07:28:56	2026-02-09 07:28:56
120	9	25	saturday	09:00:00	17:00:00	f	2026-02-09 07:28:56	2026-02-09 07:28:56
121	10	26	sunday	\N	\N	t	2026-02-09 07:41:13	2026-02-09 07:41:13
122	10	26	monday	09:00:00	23:00:00	f	2026-02-09 07:41:13	2026-02-09 07:41:13
123	10	26	tuesday	\N	\N	t	2026-02-09 07:41:13	2026-02-09 07:41:13
124	10	26	wednesday	\N	\N	t	2026-02-09 07:41:13	2026-02-09 07:41:13
125	10	26	thursday	\N	\N	t	2026-02-09 07:41:13	2026-02-09 07:41:13
126	10	26	friday	\N	\N	t	2026-02-09 07:41:13	2026-02-09 07:41:13
127	10	26	saturday	09:00:00	17:00:00	f	2026-02-09 07:41:13	2026-02-09 07:41:13
128	11	27	Sun	\N	\N	t	2026-02-09 07:45:40	2026-02-09 07:45:40
129	11	27	Mon	09:00:00	23:00:00	f	2026-02-09 07:45:40	2026-02-09 07:45:40
130	11	27	Tue	\N	\N	t	2026-02-09 07:45:40	2026-02-09 07:45:40
131	11	27	Wed	\N	\N	t	2026-02-09 07:45:40	2026-02-09 07:45:40
132	11	27	Thu	\N	\N	t	2026-02-09 07:45:40	2026-02-09 07:45:40
133	11	27	Fri	\N	\N	t	2026-02-09 07:45:40	2026-02-09 07:45:40
134	11	27	Sat	09:00:00	17:00:00	f	2026-02-09 07:45:40	2026-02-09 07:45:40
85	4	20	Mon	09:00:00	17:00:00	f	2026-02-08 15:39:52	2026-02-08 15:39:52
86	4	20	Tue	09:00:00	17:00:00	f	2026-02-08 15:39:52	2026-02-08 15:39:52
87	4	20	Wed	09:00:00	17:00:00	f	2026-02-08 15:39:52	2026-02-08 15:39:52
88	4	20	Thu	09:00:00	17:00:00	f	2026-02-08 15:39:52	2026-02-08 15:39:52
89	4	20	Fri	09:00:00	17:00:00	f	2026-02-08 15:39:52	2026-02-08 15:39:52
90	4	20	Sat	09:00:00	17:00:00	f	2026-02-08 15:39:52	2026-02-08 15:39:52
91	4	20	Sun	\N	\N	t	2026-02-08 15:39:52	2026-02-08 15:39:52
170	13	33	Mon	00:00:00	12:00:00	f	2026-02-10 11:45:36	2026-02-10 11:45:36
172	13	33	Wed	09:00:00	17:00:00	f	2026-02-10 11:45:36	2026-02-10 11:45:36
173	13	33	Thu	09:00:00	17:00:00	f	2026-02-10 11:45:36	2026-02-10 11:45:36
174	13	33	Fri	09:00:00	17:00:00	f	2026-02-10 11:45:36	2026-02-10 11:45:36
175	13	33	Sat	09:00:00	17:00:00	f	2026-02-10 11:45:36	2026-02-10 11:45:36
176	13	33	Sun	09:00:00	17:00:00	f	2026-02-10 11:45:36	2026-02-10 11:45:36
171	13	33	Tue	00:00:00	12:00:00	f	2026-02-10 11:45:36	2026-02-10 11:45:36
177	12	28	Sun	\N	\N	t	2026-02-10 11:52:14	2026-02-10 11:52:14
178	12	28	Mon	09:00:00	23:00:00	f	2026-02-10 11:52:14	2026-02-10 11:52:14
179	12	28	Tue	\N	\N	t	2026-02-10 11:52:14	2026-02-10 11:52:14
180	12	28	Wed	\N	\N	t	2026-02-10 11:52:14	2026-02-10 11:52:14
181	12	28	Thu	00:00:00	12:00:00	f	2026-02-10 11:52:14	2026-02-10 11:52:14
182	12	28	Fri	\N	\N	t	2026-02-10 11:52:14	2026-02-10 11:52:14
183	12	28	Sat	09:00:00	17:00:00	f	2026-02-10 11:52:14	2026-02-10 11:52:14
184	14	35	Mon	09:00:00	09:00:00	f	2026-02-11 04:59:48	2026-02-11 04:59:48
185	14	35	Tue	09:00:00	09:00:00	f	2026-02-11 04:59:48	2026-02-11 04:59:48
186	14	35	Wed	09:00:00	09:00:00	f	2026-02-11 04:59:48	2026-02-11 04:59:48
187	14	35	Thu	09:00:00	09:00:00	f	2026-02-11 04:59:48	2026-02-11 04:59:48
188	14	35	Fri	09:00:00	09:00:00	f	2026-02-11 04:59:48	2026-02-11 04:59:48
189	14	35	Sat	09:00:00	09:00:00	f	2026-02-11 04:59:48	2026-02-11 04:59:48
190	14	35	Sun	09:00:00	09:00:00	f	2026-02-11 04:59:48	2026-02-11 04:59:48
191	15	36	Mon	09:00:00	09:00:00	f	2026-02-11 11:17:44	2026-02-11 11:17:44
192	15	36	Tue	09:00:00	09:00:00	f	2026-02-11 11:17:44	2026-02-11 11:17:44
193	15	36	Wed	09:00:00	09:00:00	f	2026-02-11 11:17:44	2026-02-11 11:17:44
194	15	36	Thu	09:00:00	09:00:00	f	2026-02-11 11:17:44	2026-02-11 11:17:44
195	15	36	Fri	09:00:00	09:00:00	f	2026-02-11 11:17:44	2026-02-11 11:17:44
196	15	36	Sat	09:00:00	09:00:00	f	2026-02-11 11:17:44	2026-02-11 11:17:44
197	15	36	Sun	09:00:00	09:00:00	f	2026-02-11 11:17:44	2026-02-11 11:17:44
198	16	37	Mon	09:00:00	09:00:00	f	2026-02-11 11:24:18	2026-02-11 11:24:18
471	34	88	Mon	09:00:00	02:20:00	f	2026-05-04 03:43:44	2026-05-04 03:43:44
472	34	88	Tue	09:00:00	17:00:00	f	2026-05-04 03:43:44	2026-05-04 03:43:44
473	34	88	Wed	09:00:00	17:00:00	f	2026-05-04 03:43:44	2026-05-04 03:43:44
474	34	88	Thu	09:00:00	17:00:00	f	2026-05-04 03:43:44	2026-05-04 03:43:44
475	34	88	Fri	09:00:00	17:00:00	f	2026-05-04 03:43:44	2026-05-04 03:43:44
476	34	88	Sat	09:00:00	17:00:00	f	2026-05-04 03:43:44	2026-05-04 03:43:44
477	34	88	Sun	09:00:00	17:00:00	f	2026-05-04 03:43:44	2026-05-04 03:43:44
199	16	37	Tue	09:00:00	09:00:00	f	2026-02-11 11:24:18	2026-02-11 11:24:18
200	16	37	Wed	09:00:00	09:00:00	f	2026-02-11 11:24:18	2026-02-11 11:24:18
201	16	37	Thu	09:00:00	09:00:00	f	2026-02-11 11:24:18	2026-02-11 11:24:18
202	16	37	Fri	09:00:00	09:00:00	f	2026-02-11 11:24:18	2026-02-11 11:24:18
203	16	37	Sat	09:00:00	09:00:00	f	2026-02-11 11:24:18	2026-02-11 11:24:18
204	16	37	Sun	09:00:00	09:00:00	f	2026-02-11 11:24:18	2026-02-11 11:24:18
205	17	38	Mon	09:00:00	17:00:00	f	2026-02-11 12:03:12	2026-02-11 12:03:12
206	17	38	Tue	09:00:00	17:00:00	f	2026-02-11 12:03:12	2026-02-11 12:03:12
207	17	38	Wed	09:00:00	17:00:00	f	2026-02-11 12:03:12	2026-02-11 12:03:12
208	17	38	Thu	09:00:00	17:00:00	f	2026-02-11 12:03:12	2026-02-11 12:03:12
209	17	38	Fri	09:00:00	17:00:00	f	2026-02-11 12:03:12	2026-02-11 12:03:12
210	17	38	Sat	09:00:00	17:00:00	f	2026-02-11 12:03:12	2026-02-11 12:03:12
211	17	38	Sun	09:00:00	17:00:00	f	2026-02-11 12:03:12	2026-02-11 12:03:12
212	18	39	Mon	09:00:00	20:00:00	f	2026-02-11 16:24:45	2026-02-11 16:24:45
213	18	39	Tue	09:00:00	17:00:00	f	2026-02-11 16:24:45	2026-02-11 16:24:45
214	18	39	Wed	09:00:00	17:00:00	f	2026-02-11 16:24:45	2026-02-11 16:24:45
215	18	39	Thu	09:00:00	17:00:00	f	2026-02-11 16:24:45	2026-02-11 16:24:45
216	18	39	Fri	09:00:00	17:00:00	f	2026-02-11 16:24:45	2026-02-11 16:24:45
217	18	39	Sat	09:00:00	17:00:00	f	2026-02-11 16:24:45	2026-02-11 16:24:45
218	18	39	Sun	09:00:00	17:00:00	f	2026-02-11 16:24:45	2026-02-11 16:24:45
219	19	40	Sun	\N	\N	t	2026-02-12 04:47:38	2026-02-12 04:47:38
220	19	40	Mon	09:00:00	23:00:00	f	2026-02-12 04:47:38	2026-02-12 04:47:38
221	19	40	Tue	\N	\N	t	2026-02-12 04:47:38	2026-02-12 04:47:38
222	19	40	Wed	\N	\N	t	2026-02-12 04:47:38	2026-02-12 04:47:38
223	19	40	Thu	\N	\N	t	2026-02-12 04:47:38	2026-02-12 04:47:38
224	19	40	Fri	\N	\N	t	2026-02-12 04:47:38	2026-02-12 04:47:38
225	19	40	Sat	09:00:00	17:00:00	f	2026-02-12 04:47:38	2026-02-12 04:47:38
226	20	42	Mon	09:00:00	17:00:00	f	2026-02-12 11:48:36	2026-02-12 11:48:36
227	20	42	Tue	09:00:00	17:00:00	f	2026-02-12 11:48:36	2026-02-12 11:48:36
228	20	42	Wed	09:00:00	17:00:00	f	2026-02-12 11:48:36	2026-02-12 11:48:36
229	20	42	Thu	09:00:00	17:00:00	f	2026-02-12 11:48:36	2026-02-12 11:48:36
230	20	42	Fri	09:00:00	17:00:00	f	2026-02-12 11:48:36	2026-02-12 11:48:36
231	20	42	Sat	09:00:00	17:00:00	f	2026-02-12 11:48:36	2026-02-12 11:48:36
232	20	42	Sun	09:00:00	17:00:00	f	2026-02-12 11:48:36	2026-02-12 11:48:36
233	21	43	Mon	09:00:00	17:00:00	f	2026-02-12 12:06:41	2026-02-12 12:06:41
234	21	43	Tue	09:00:00	17:00:00	f	2026-02-12 12:06:41	2026-02-12 12:06:41
235	21	43	Wed	09:00:00	17:00:00	f	2026-02-12 12:06:41	2026-02-12 12:06:41
236	21	43	Thu	09:00:00	17:00:00	f	2026-02-12 12:06:41	2026-02-12 12:06:41
237	21	43	Fri	09:00:00	17:00:00	f	2026-02-12 12:06:41	2026-02-12 12:06:41
238	21	43	Sat	09:00:00	17:00:00	f	2026-02-12 12:06:41	2026-02-12 12:06:41
239	21	43	Sun	09:00:00	17:00:00	f	2026-02-12 12:06:41	2026-02-12 12:06:41
240	22	47	Mon	09:00:00	17:00:00	f	2026-02-13 03:05:33	2026-02-13 03:05:33
241	22	47	Tue	09:00:00	17:00:00	f	2026-02-13 03:05:33	2026-02-13 03:05:33
242	22	47	Wed	09:00:00	17:00:00	f	2026-02-13 03:05:33	2026-02-13 03:05:33
243	22	47	Thu	09:00:00	17:00:00	f	2026-02-13 03:05:33	2026-02-13 03:05:33
244	22	47	Fri	09:00:00	17:00:00	f	2026-02-13 03:05:33	2026-02-13 03:05:33
245	22	47	Sat	09:00:00	17:00:00	f	2026-02-13 03:05:33	2026-02-13 03:05:33
246	22	47	Sun	09:00:00	17:00:00	f	2026-02-13 03:05:33	2026-02-13 03:05:33
247	23	57	Mon	09:00:00	17:00:00	f	2026-02-15 14:57:10	2026-02-15 14:57:10
248	23	57	Tue	09:00:00	17:00:00	f	2026-02-15 14:57:10	2026-02-15 14:57:10
249	23	57	Wed	09:00:00	17:00:00	f	2026-02-15 14:57:10	2026-02-15 14:57:10
250	23	57	Thu	09:00:00	17:00:00	f	2026-02-15 14:57:10	2026-02-15 14:57:10
251	23	57	Fri	09:00:00	17:00:00	f	2026-02-15 14:57:10	2026-02-15 14:57:10
252	23	57	Sat	09:00:00	17:00:00	f	2026-02-15 14:57:10	2026-02-15 14:57:10
253	23	57	Sun	\N	\N	t	2026-02-15 14:57:10	2026-02-15 14:57:10
261	24	62	Mon	09:00:00	17:00:00	f	2026-02-16 10:38:42	2026-02-16 10:38:42
262	24	62	Tue	09:00:00	17:00:00	f	2026-02-16 10:38:42	2026-02-16 10:38:42
263	24	62	Wed	09:00:00	17:00:00	f	2026-02-16 10:38:42	2026-02-16 10:38:42
264	24	62	Thu	09:00:00	17:00:00	f	2026-02-16 10:38:42	2026-02-16 10:38:42
265	24	62	Fri	09:00:00	17:00:00	f	2026-02-16 10:38:42	2026-02-16 10:38:42
266	24	62	Sat	09:00:00	17:00:00	f	2026-02-16 10:38:42	2026-02-16 10:38:42
267	24	62	Sun	09:00:00	17:00:00	f	2026-02-16 10:38:42	2026-02-16 10:38:42
268	25	63	Sun	\N	\N	t	2026-02-16 11:38:28	2026-02-16 11:38:28
269	25	63	Mon	09:00:00	23:00:00	f	2026-02-16 11:38:28	2026-02-16 11:38:28
270	25	63	Tue	\N	\N	t	2026-02-16 11:38:28	2026-02-16 11:38:28
271	25	63	Wed	\N	\N	t	2026-02-16 11:38:28	2026-02-16 11:38:28
272	25	63	Thu	\N	\N	t	2026-02-16 11:38:28	2026-02-16 11:38:28
273	25	63	Fri	\N	\N	t	2026-02-16 11:38:28	2026-02-16 11:38:28
274	25	63	Sat	09:00:00	17:00:00	f	2026-02-16 11:38:28	2026-02-16 11:38:28
275	1	2	Mon	09:00:00	12:00:00	f	2026-02-16 14:21:29	2026-02-16 14:21:29
276	1	2	Tue	09:00:00	17:00:00	f	2026-02-16 14:21:29	2026-02-16 14:21:29
277	1	2	Wed	09:00:00	17:00:00	f	2026-02-16 14:21:29	2026-02-16 14:21:29
278	1	2	Thu	09:00:00	17:00:00	f	2026-02-16 14:21:29	2026-02-16 14:21:29
279	1	2	Fri	09:00:00	17:00:00	f	2026-02-16 14:21:29	2026-02-16 14:21:29
280	1	2	Sat	09:00:00	17:00:00	f	2026-02-16 14:21:29	2026-02-16 14:21:29
281	1	2	Sun	09:00:00	17:00:00	f	2026-02-16 14:21:29	2026-02-16 14:21:29
478	35	89	Mon	09:00:00	17:00:00	f	2026-05-04 09:08:05	2026-05-04 09:08:05
479	35	89	Tue	09:00:00	17:00:00	f	2026-05-04 09:08:05	2026-05-04 09:08:05
480	35	89	Wed	09:00:00	17:00:00	f	2026-05-04 09:08:05	2026-05-04 09:08:05
481	35	89	Thu	09:00:00	17:00:00	f	2026-05-04 09:08:05	2026-05-04 09:08:05
482	35	89	Fri	09:00:00	17:00:00	f	2026-05-04 09:08:05	2026-05-04 09:08:05
483	35	89	Sat	09:00:00	17:00:00	f	2026-05-04 09:08:05	2026-05-04 09:08:05
484	35	89	Sun	09:00:00	17:00:00	f	2026-05-04 09:08:05	2026-05-04 09:08:05
464	3	4	Mon	09:03:00	05:00:00	f	2026-05-03 14:18:23	2026-05-03 14:18:23
465	3	4	Tue	09:00:00	17:00:00	f	2026-05-03 14:18:23	2026-05-03 14:18:23
466	3	4	Wed	09:00:00	17:00:00	f	2026-05-03 14:18:23	2026-05-03 14:18:23
467	3	4	Thu	09:00:00	17:00:00	f	2026-05-03 14:18:23	2026-05-03 14:18:23
468	3	4	Fri	09:00:00	17:00:00	f	2026-05-03 14:18:23	2026-05-03 14:18:23
469	3	4	Sat	09:00:00	17:00:00	f	2026-05-03 14:18:23	2026-05-03 14:18:23
470	3	4	Sun	09:00:00	23:00:00	f	2026-05-03 14:18:23	2026-05-03 14:18:23
485	36	91	Mon	09:00:00	02:00:00	f	2026-05-04 12:26:28	2026-05-04 12:26:28
486	36	91	Tue	09:00:00	06:00:00	f	2026-05-04 12:26:28	2026-05-04 12:26:28
487	36	91	Wed	09:00:00	17:00:00	f	2026-05-04 12:26:28	2026-05-04 12:26:28
488	36	91	Thu	09:00:00	17:00:00	f	2026-05-04 12:26:28	2026-05-04 12:26:28
489	36	91	Fri	09:00:00	17:00:00	f	2026-05-04 12:26:28	2026-05-04 12:26:28
490	36	91	Sat	09:00:00	17:00:00	f	2026-05-04 12:26:28	2026-05-04 12:26:28
491	36	91	Sun	09:00:00	17:00:00	f	2026-05-04 12:26:28	2026-05-04 12:26:28
310	29	71	Mon	09:00:00	17:00:00	f	2026-02-16 18:21:23	2026-02-16 18:21:23
311	29	71	Tue	09:00:00	17:00:00	f	2026-02-16 18:21:23	2026-02-16 18:21:23
312	29	71	Wed	09:00:00	17:00:00	f	2026-02-16 18:21:23	2026-02-16 18:21:23
313	29	71	Thu	09:00:00	17:00:00	f	2026-02-16 18:21:23	2026-02-16 18:21:23
314	29	71	Fri	09:00:00	17:00:00	f	2026-02-16 18:21:23	2026-02-16 18:21:23
315	29	71	Sat	09:00:00	17:00:00	f	2026-02-16 18:21:23	2026-02-16 18:21:23
316	29	71	Sun	09:00:00	17:00:00	f	2026-02-16 18:21:23	2026-02-16 18:21:23
331	31	79	Mon	09:00:00	17:00:00	f	2026-04-29 12:25:00	2026-04-29 12:25:00
332	31	79	Tue	09:00:00	17:00:00	f	2026-04-29 12:25:00	2026-04-29 12:25:00
333	31	79	Wed	09:00:00	17:00:00	f	2026-04-29 12:25:00	2026-04-29 12:25:00
334	31	79	Thu	09:00:00	17:00:00	f	2026-04-29 12:25:00	2026-04-29 12:25:00
335	31	79	Fri	09:00:00	17:00:00	f	2026-04-29 12:25:00	2026-04-29 12:25:00
336	31	79	Sat	09:00:00	17:00:00	f	2026-04-29 12:25:00	2026-04-29 12:25:00
337	31	79	Sun	09:00:00	17:00:00	f	2026-04-29 12:25:00	2026-04-29 12:25:00
359	33	83	Mon	09:00:00	01:08:00	f	2026-04-30 13:03:03	2026-04-30 13:03:03
360	33	83	Tue	09:00:00	00:00:00	f	2026-04-30 13:03:03	2026-04-30 13:03:03
361	33	83	Wed	\N	\N	t	2026-04-30 13:03:03	2026-04-30 13:03:03
362	33	83	Thu	\N	\N	t	2026-04-30 13:03:03	2026-04-30 13:03:03
363	33	83	Fri	\N	\N	t	2026-04-30 13:03:03	2026-04-30 13:03:03
364	33	83	Sat	\N	\N	t	2026-04-30 13:03:03	2026-04-30 13:03:03
365	33	83	Sun	\N	\N	t	2026-04-30 13:03:03	2026-04-30 13:03:03
373	5	21	Mon	09:00:00	17:00:00	f	2026-05-01 13:12:01	2026-05-01 13:12:01
374	5	21	Tue	09:00:00	17:00:00	f	2026-05-01 13:12:01	2026-05-01 13:12:01
375	5	21	Wed	09:00:00	17:00:00	f	2026-05-01 13:12:01	2026-05-01 13:12:01
376	5	21	Thu	09:00:00	17:00:00	f	2026-05-01 13:12:01	2026-05-01 13:12:01
377	5	21	Fri	09:00:00	17:00:00	f	2026-05-01 13:12:01	2026-05-01 13:12:01
378	5	21	Sat	09:00:00	17:00:00	f	2026-05-01 13:12:01	2026-05-01 13:12:01
379	5	21	Sun	09:00:00	17:00:00	f	2026-05-01 13:12:01	2026-05-01 13:12:01
380	27	69	Mon	09:00:00	17:00:00	f	2026-05-01 13:30:56	2026-05-01 13:30:56
381	27	69	Tue	09:00:00	17:00:00	f	2026-05-01 13:30:56	2026-05-01 13:30:56
382	27	69	Wed	09:00:00	17:00:00	f	2026-05-01 13:30:56	2026-05-01 13:30:56
383	27	69	Thu	09:00:00	17:00:00	f	2026-05-01 13:30:56	2026-05-01 13:30:56
384	27	69	Fri	09:00:00	17:00:00	f	2026-05-01 13:30:56	2026-05-01 13:30:56
385	27	69	Sat	09:00:00	17:00:00	f	2026-05-01 13:30:56	2026-05-01 13:30:56
386	27	69	Sun	09:00:00	17:00:00	f	2026-05-01 13:30:56	2026-05-01 13:30:56
387	26	67	Mon	09:00:00	17:00:00	f	2026-05-01 13:54:46	2026-05-01 13:54:46
388	26	67	Tue	09:00:00	17:00:00	f	2026-05-01 13:54:46	2026-05-01 13:54:46
389	26	67	Wed	09:00:00	17:00:00	f	2026-05-01 13:54:46	2026-05-01 13:54:46
390	26	67	Thu	09:00:00	17:00:00	f	2026-05-01 13:54:46	2026-05-01 13:54:46
391	26	67	Fri	09:00:00	17:00:00	f	2026-05-01 13:54:46	2026-05-01 13:54:46
392	26	67	Sat	09:00:00	17:00:00	f	2026-05-01 13:54:46	2026-05-01 13:54:46
393	26	67	Sun	09:00:00	17:00:00	f	2026-05-01 13:54:46	2026-05-01 13:54:46
394	28	70	Mon	09:00:00	17:00:00	f	2026-05-01 14:06:55	2026-05-01 14:06:55
395	28	70	Tue	09:00:00	17:00:00	f	2026-05-01 14:06:55	2026-05-01 14:06:55
396	28	70	Wed	09:00:00	17:00:00	f	2026-05-01 14:06:55	2026-05-01 14:06:55
397	28	70	Thu	09:00:00	17:00:00	f	2026-05-01 14:06:55	2026-05-01 14:06:55
398	28	70	Fri	09:00:00	17:00:00	f	2026-05-01 14:06:55	2026-05-01 14:06:55
399	28	70	Sat	09:00:00	17:00:00	f	2026-05-01 14:06:55	2026-05-01 14:06:55
400	28	70	Sun	09:00:00	17:00:00	f	2026-05-01 14:06:55	2026-05-01 14:06:55
408	32	80	Mon	09:00:00	17:00:00	f	2026-05-01 19:22:18	2026-05-01 19:22:18
409	32	80	Tue	09:00:00	17:00:00	f	2026-05-01 19:22:18	2026-05-01 19:22:18
410	32	80	Wed	09:00:00	17:00:00	f	2026-05-01 19:22:18	2026-05-01 19:22:18
411	32	80	Thu	09:00:00	17:00:00	f	2026-05-01 19:22:18	2026-05-01 19:22:18
412	32	80	Fri	09:00:00	17:00:00	f	2026-05-01 19:22:18	2026-05-01 19:22:18
413	32	80	Sat	09:00:00	17:00:00	f	2026-05-01 19:22:18	2026-05-01 19:22:18
414	32	80	Sun	09:00:00	17:00:00	f	2026-05-01 19:22:18	2026-05-01 19:22:18
422	30	72	Mon	09:00:00	17:00:00	f	2026-05-02 10:35:29	2026-05-02 10:35:29
423	30	72	Tue	09:00:00	17:00:00	f	2026-05-02 10:35:29	2026-05-02 10:35:29
424	30	72	Wed	09:00:00	17:00:00	f	2026-05-02 10:35:29	2026-05-02 10:35:29
425	30	72	Thu	09:00:00	17:00:00	f	2026-05-02 10:35:29	2026-05-02 10:35:29
426	30	72	Fri	09:00:00	17:00:00	f	2026-05-02 10:35:29	2026-05-02 10:35:29
427	30	72	Sat	09:00:00	17:00:00	f	2026-05-02 10:35:29	2026-05-02 10:35:29
428	30	72	Sun	09:00:00	17:00:00	f	2026-05-02 10:35:29	2026-05-02 10:35:29
\.


--
-- Data for Name: voucher_branches; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_branches (id, voucher_id, vendor_branch_id, created_at, updated_at) FROM stdin;
2	6	1	2026-02-03 04:39:48	2026-02-03 04:39:48
3	5	1	2026-02-03 04:40:01	2026-02-03 04:40:01
5	2	3	2026-02-03 04:40:46	2026-02-03 04:40:46
6	3	2	2026-02-03 04:41:03	2026-02-03 04:41:03
7	1	3	2026-02-05 04:59:22	2026-02-05 04:59:22
8	8	6	2026-02-08 15:18:11	2026-02-08 15:18:11
9	8	5	2026-02-08 15:18:11	2026-02-08 15:18:11
10	9	7	2026-02-08 15:35:42	2026-02-08 15:35:42
11	9	5	2026-02-08 15:35:42	2026-02-08 15:35:42
12	10	10	2026-02-12 11:42:26	2026-02-12 11:42:26
13	10	8	2026-02-12 11:42:26	2026-02-12 11:42:26
14	11	11	2026-02-14 07:06:54	2026-02-14 07:06:54
15	12	11	2026-02-14 07:13:47	2026-02-14 07:13:47
17	7	12	2026-02-14 08:06:48	2026-02-14 08:06:48
18	7	1	2026-02-14 08:09:08	2026-02-14 08:09:08
20	13	4	2026-02-16 09:38:06	2026-02-16 09:38:06
21	13	1	2026-02-16 09:38:06	2026-02-16 09:38:06
22	5	14	2026-02-16 10:29:37	2026-02-16 10:29:37
24	14	3	2026-02-16 14:31:06	2026-02-16 14:31:06
25	15	15	2026-02-16 15:49:57	2026-02-16 15:49:57
26	16	18	2026-02-16 16:56:54	2026-02-16 16:56:54
27	17	19	2026-02-16 17:33:30	2026-02-16 17:33:30
28	18	21	2026-02-16 17:58:57	2026-02-16 17:58:57
29	19	21	2026-02-16 18:07:54	2026-02-16 18:07:54
30	20	22	2026-02-16 18:28:25	2026-02-16 18:28:25
31	4	14	2026-02-16 18:36:15	2026-02-16 18:36:15
33	22	24	2026-05-02 09:35:30	2026-05-02 09:35:30
34	21	25	2026-05-02 10:16:01	2026-05-02 10:16:01
35	23	12	2026-05-02 10:51:54	2026-05-02 10:51:54
36	24	1	2026-05-02 12:02:34	2026-05-02 12:02:34
37	5	12	2026-05-02 17:38:14	2026-05-02 17:38:14
38	25	12	2026-05-02 19:08:10	2026-05-02 19:08:10
39	26	12	2026-05-03 12:32:49	2026-05-03 12:32:49
40	27	12	2026-05-03 14:57:33	2026-05-03 14:57:33
41	28	12	2026-05-03 15:08:27	2026-05-03 15:08:27
42	29	12	2026-05-03 15:36:43	2026-05-03 15:36:43
43	30	12	2026-05-03 16:30:57	2026-05-03 16:30:57
44	31	12	2026-05-03 16:52:09	2026-05-03 16:52:09
45	32	12	2026-05-03 19:18:16	2026-05-03 19:18:16
46	33	27	2026-05-04 04:01:57	2026-05-04 04:01:57
47	33	26	2026-05-04 04:01:57	2026-05-04 04:01:57
48	34	27	2026-05-04 04:06:43	2026-05-04 04:06:43
49	34	26	2026-05-04 04:06:43	2026-05-04 04:06:43
50	35	1	2026-05-04 11:33:44	2026-05-04 11:33:44
51	35	12	2026-05-04 11:33:44	2026-05-04 11:33:44
\.


--
-- Data for Name: voucher_categories; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_categories (id, voucher_id, category_id, created_at, updated_at) FROM stdin;
4	3	4	2026-01-31 14:50:06	2026-01-31 14:50:06
5	3	5	2026-01-31 14:50:06	2026-01-31 14:50:06
6	4	4	2026-02-01 06:55:18	2026-02-01 06:55:18
8	5	4	2026-02-01 07:01:36	2026-02-01 07:01:36
11	2	5	2026-02-03 04:40:46	2026-02-03 04:40:46
12	1	5	2026-02-05 04:59:22	2026-02-05 04:59:22
13	8	11	2026-02-08 15:18:11	2026-02-08 15:18:11
14	9	11	2026-02-08 15:35:42	2026-02-08 15:35:42
15	10	8	2026-02-12 11:42:26	2026-02-12 11:42:26
16	11	11	2026-02-14 07:04:43	2026-02-14 07:04:43
17	12	11	2026-02-14 07:13:47	2026-02-14 07:13:47
18	13	4	2026-02-16 09:34:56	2026-02-16 09:34:56
19	7	4	2026-02-16 14:14:44	2026-02-16 14:14:44
20	6	4	2026-02-16 14:15:26	2026-02-16 14:15:26
21	14	5	2026-02-16 14:31:06	2026-02-16 14:31:06
22	15	4	2026-02-16 15:49:57	2026-02-16 15:49:57
23	16	7	2026-02-16 16:56:54	2026-02-16 16:56:54
24	17	7	2026-02-16 17:33:30	2026-02-16 17:33:30
25	18	9	2026-02-16 17:56:01	2026-02-16 17:56:01
26	19	9	2026-02-16 18:07:54	2026-02-16 18:07:54
27	20	10	2026-02-16 18:23:53	2026-02-16 18:23:53
29	22	9	2026-04-30 10:41:05	2026-04-30 10:41:05
30	21	11	2026-05-01 09:59:59	2026-05-01 09:59:59
31	23	4	2026-05-02 10:51:54	2026-05-02 10:51:54
32	24	4	2026-05-02 12:02:34	2026-05-02 12:02:34
33	25	4	2026-05-02 19:08:10	2026-05-02 19:08:10
34	26	4	2026-05-03 12:32:49	2026-05-03 12:32:49
35	27	4	2026-05-03 14:57:33	2026-05-03 14:57:33
36	28	4	2026-05-03 15:08:27	2026-05-03 15:08:27
37	29	4	2026-05-03 15:36:43	2026-05-03 15:36:43
38	30	4	2026-05-03 16:30:57	2026-05-03 16:30:57
39	31	4	2026-05-03 16:52:09	2026-05-03 16:52:09
40	32	4	2026-05-03 19:18:16	2026-05-03 19:18:16
41	33	4	2026-05-04 04:01:57	2026-05-04 04:01:57
42	34	4	2026-05-04 04:06:43	2026-05-04 04:06:43
43	35	4	2026-05-04 11:33:44	2026-05-04 11:33:44
\.


--
-- Data for Name: voucher_favorites; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_favorites (id, user_id, voucher_id, created_at, updated_at) FROM stdin;
112	15	4	2026-02-10 08:14:41	2026-02-10 08:14:41
113	15	5	2026-02-10 08:14:44	2026-02-10 08:14:44
119	41	5	2026-02-12 11:17:38	2026-02-12 11:17:38
125	44	7	2026-02-13 19:11:01	2026-02-13 19:11:01
127	8	6	2026-02-14 00:03:46	2026-02-14 00:03:46
128	8	11	2026-02-14 07:15:16	2026-02-14 07:15:16
129	8	12	2026-02-14 07:15:18	2026-02-14 07:15:18
130	44	11	2026-02-14 07:58:57	2026-02-14 07:58:57
132	66	5	2026-02-16 15:28:02	2026-02-16 15:28:02
22	13	3	2026-02-06 12:21:56	2026-02-06 12:21:56
133	66	6	2026-02-16 15:28:10	2026-02-16 15:28:10
134	66	12	2026-02-16 15:28:17	2026-02-16 15:28:17
136	64	4	2026-02-17 09:49:20	2026-02-17 09:49:20
137	15	6	2026-02-18 23:43:36	2026-02-18 23:43:36
138	75	15	2026-02-22 15:52:39	2026-02-22 15:52:39
95	16	3	2026-02-06 23:33:20	2026-02-06 23:33:20
96	16	5	2026-02-06 23:33:26	2026-02-06 23:33:26
101	13	4	2026-02-07 07:10:22	2026-02-07 07:10:22
51	17	4	2026-02-06 14:11:09	2026-02-06 14:11:09
110	16	8	2026-02-08 15:40:44	2026-02-08 15:40:44
111	16	9	2026-02-09 05:47:40	2026-02-09 05:47:40
145	78	23	2026-05-02 12:49:57	2026-05-02 12:49:57
\.


--
-- Data for Name: voucher_redemption_codes; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_redemption_codes (id, voucher_id, user_id, code, bill_amount, expires_at, is_used, created_at, updated_at, order_number) FROM stdin;
1	4	5	SQRPKAR0	1000.00	2026-02-04 07:56:41	t	2026-02-04 07:46:41	2026-02-04 07:49:41	\N
2	4	5	8C17GA3K	1000.00	2026-02-04 08:00:57	f	2026-02-04 07:50:57	2026-02-04 07:50:57	\N
3	5	5	CZSYP6RH	1000.00	2026-02-04 08:01:05	t	2026-02-04 07:51:05	2026-02-04 07:51:18	\N
4	6	5	BWDXCJ1F	100.00	2026-02-04 08:02:21	t	2026-02-04 07:52:21	2026-02-04 07:52:31	\N
5	6	5	FCV1YRQB	100.00	2026-02-04 08:03:21	t	2026-02-04 07:53:21	2026-02-04 07:53:33	\N
6	7	5	VCQNOJ3H	100.00	2026-02-04 08:30:16	t	2026-02-04 08:20:16	2026-02-04 08:20:25	\N
7	7	5	UVHC5QDA	1000.00	2026-02-05 09:25:21	f	2026-02-05 09:15:21	2026-02-05 09:15:21	#IND-780267
8	7	5	ZCYHSVC5	1000.00	2026-02-05 09:56:07	f	2026-02-05 09:46:07	2026-02-05 09:46:07	#IND-723437
9	7	5	VUZJCGZU	1000.00	2026-02-05 10:10:07	t	2026-02-05 10:00:07	2026-02-05 10:00:36	#IND-912581
10	7	11	NPQ4SR0I	1000.00	2026-02-07 06:16:08	f	2026-02-07 06:06:08	2026-02-07 06:06:08	#IND-469972
11	7	11	HZ0BASB6	1000.00	2026-02-07 08:44:08	t	2026-02-07 08:34:08	2026-02-07 08:38:12	#IND-173370
12	1	11	DIZVY4FU	1000.00	2026-02-07 08:48:36	t	2026-02-07 08:38:36	2026-02-07 08:38:45	#IND-398565
13	3	18	YW0U0RTN	100.00	2026-02-07 11:10:22	f	2026-02-07 11:00:22	2026-02-07 11:00:22	#IND-569326
14	3	18	U1QHSAQF	25.00	2026-02-07 14:04:07	f	2026-02-07 13:54:07	2026-02-07 13:54:07	#IND-425230
15	7	5	IZPPUJ39	1000.00	2026-02-07 14:07:40	f	2026-02-07 13:57:40	2026-02-07 13:57:40	#IND-962568
16	3	18	UEA8F5KT	100.00	2026-02-07 14:19:05	f	2026-02-07 14:09:05	2026-02-07 14:09:05	#IND-300296
17	3	18	UG3XZEOY	200.00	2026-02-07 14:56:38	f	2026-02-07 14:46:38	2026-02-07 14:46:38	#IND-534623
39	7	44	MSIJSBTD	55.00	2026-02-12 18:18:45	t	2026-02-12 18:08:45	2026-02-12 18:08:49	#IND-781813
18	3	18	R1FLSRWS	600.00	2026-02-07 15:07:32	f	2026-02-07 14:57:32	2026-02-07 15:01:42	#IND-855631
19	4	18	Z4MEJNNS	25.00	2026-02-07 15:12:05	f	2026-02-07 15:02:05	2026-02-07 15:08:32	#IND-417035
20	7	18	K94IKZH2	2500.00	2026-02-07 15:21:55	f	2026-02-07 15:11:55	2026-02-07 15:11:55	#IND-343605
21	4	16	F4M8DOHF	2000.00	2026-02-08 14:46:01	f	2026-02-08 14:36:01	2026-02-08 14:36:01	#IND-733468
22	1	16	LU2ZMGAV	33.00	2026-02-08 15:29:48	f	2026-02-08 15:19:49	2026-02-08 15:19:49	#IND-266465
23	3	18	MU5ZFMMT	25.00	2026-02-08 15:51:40	f	2026-02-08 15:41:40	2026-02-08 15:41:40	#IND-277726
24	5	41	T0AG74LB	1000.00	2026-02-12 09:50:25	f	2026-02-12 09:40:25	2026-02-12 09:40:25	#IND-282645
40	7	44	BM5O0SBN	255.00	2026-02-12 18:19:15	t	2026-02-12 18:09:15	2026-02-12 18:09:39	#IND-566421
25	5	44	OPCTTZBU	4646.00	2026-02-12 15:25:58	f	2026-02-12 15:15:58	2026-02-12 15:16:51	#IND-645418
26	5	44	WASKVKCV	100.00	2026-02-12 16:32:26	f	2026-02-12 16:22:26	2026-02-12 16:22:26	#IND-580648
27	7	44	RGYDXYOE	255.00	2026-02-12 17:20:10	t	2026-02-12 17:10:10	2026-02-12 17:13:25	#IND-369696
28	7	44	AOBJA13E	200.00	2026-02-12 17:45:49	t	2026-02-12 17:35:49	2026-02-12 17:35:58	#IND-387499
29	6	44	W7QGLXMG	200.00	2026-02-12 17:50:41	t	2026-02-12 17:40:41	2026-02-12 17:41:50	#IND-101363
30	6	44	IMIRAJJB	500.00	2026-02-12 17:59:51	t	2026-02-12 17:49:51	2026-02-12 17:49:58	#IND-114219
31	6	44	9YTCTTRK	555.00	2026-02-12 18:00:24	t	2026-02-12 17:50:24	2026-02-12 17:50:37	#IND-467774
32	7	44	Z00D65V8	555.00	2026-02-12 18:03:11	t	2026-02-12 17:53:11	2026-02-12 17:53:21	#IND-375764
33	7	44	0DMTOU1N	555.00	2026-02-12 18:03:52	t	2026-02-12 17:53:52	2026-02-12 17:53:59	#IND-889698
34	5	44	XXFFFPAB	555.00	2026-02-12 18:06:17	t	2026-02-12 17:56:17	2026-02-12 17:56:22	#IND-975892
35	7	44	WXVMYEZY	50.00	2026-02-12 18:09:45	t	2026-02-12 17:59:45	2026-02-12 17:59:54	#IND-595111
36	7	44	A4JHRILM	555.00	2026-02-12 18:15:37	t	2026-02-12 18:05:37	2026-02-12 18:05:43	#IND-298666
37	7	44	OGG9RV6Y	25.00	2026-02-12 18:16:13	t	2026-02-12 18:06:13	2026-02-12 18:06:20	#IND-300651
38	7	44	CXPVEGQB	255.00	2026-02-12 18:18:30	t	2026-02-12 18:08:30	2026-02-12 18:08:36	#IND-919620
41	5	44	A7SGXIDL	25.00	2026-02-12 18:38:49	t	2026-02-12 18:28:49	2026-02-12 18:28:56	#IND-095009
42	5	44	OF72QWHM	50.00	2026-02-12 18:39:13	t	2026-02-12 18:29:13	2026-02-12 18:29:19	#IND-630573
43	6	44	LR9KIK2U	25.00	2026-02-12 18:39:36	t	2026-02-12 18:29:36	2026-02-12 18:29:41	#IND-509527
44	5	44	46AEP6HP	20.00	2026-02-12 19:31:21	t	2026-02-12 19:21:21	2026-02-12 19:21:28	#IND-831573
45	7	8	3GMYAUEV	2000.00	2026-02-12 20:08:14	t	2026-02-12 19:58:14	2026-02-12 20:01:21	#IND-240837
46	7	44	BLUKRR1K	25.00	2026-02-13 12:48:22	t	2026-02-13 12:38:22	2026-02-13 12:38:29	#IND-546946
47	6	44	KUJC8WMX	25.00	2026-02-13 13:02:03	t	2026-02-13 12:52:03	2026-02-13 12:52:11	#IND-982950
48	6	44	AVTB2KBH	25.00	2026-02-13 13:22:02	t	2026-02-13 13:12:02	2026-02-13 13:12:54	#IND-341168
49	6	44	KNIAV0ER	25.00	2026-02-13 13:25:30	f	2026-02-13 13:15:30	2026-02-13 13:15:30	#IND-527871
50	6	44	GJD1OD8H	25.00	2026-02-13 19:44:44	f	2026-02-13 19:34:44	2026-02-13 19:34:44	#IND-609897
51	10	8	VZ6ZGFJA	200.00	2026-02-13 22:43:44	f	2026-02-13 22:33:44	2026-02-13 22:33:44	#IND-288454
52	7	8	LXFAUVGB	1000.00	2026-02-13 22:44:46	f	2026-02-13 22:34:46	2026-02-13 22:34:46	#IND-445328
53	7	8	IKKX2WPR	1000.00	2026-02-13 23:27:02	t	2026-02-13 23:17:02	2026-02-13 23:21:26	#IND-806995
54	6	8	VR7P9MOC	2000.00	2026-02-14 00:14:19	t	2026-02-14 00:04:19	2026-02-14 00:06:24	#IND-025235
55	10	8	FK9HJQRU	2000.00	2026-02-14 03:05:59	t	2026-02-14 02:55:59	2026-02-14 02:57:54	#IND-497400
56	7	44	YJFMCNTA	25.00	2026-02-14 06:24:57	f	2026-02-14 06:14:57	2026-02-14 06:14:57	#IND-566156
57	10	44	DICTEGHC	555.00	2026-02-14 06:26:02	f	2026-02-14 06:16:02	2026-02-14 06:16:02	#IND-674970
58	6	44	2WNL22Y3	25.00	2026-02-14 17:22:49	f	2026-02-14 17:12:49	2026-02-14 17:12:49	#IND-275750
59	7	54	VLVZCQU0	1000.00	2026-02-14 17:23:51	t	2026-02-14 17:13:51	2026-02-14 17:15:50	#IND-364669
60	6	54	MZMWV2ZE	100.00	2026-02-14 17:56:40	t	2026-02-14 17:46:40	2026-02-14 17:47:53	#IND-781311
61	7	54	NLBVRJ2K	250.00	2026-02-14 18:01:28	t	2026-02-14 17:51:28	2026-02-14 17:52:32	#IND-197691
62	4	8	PTFKKDDX	2000.00	2026-02-14 18:41:46	t	2026-02-14 18:31:46	2026-02-14 18:32:18	#IND-017846
63	6	8	SOHE1DMD	2000.00	2026-02-14 18:43:39	t	2026-02-14 18:33:39	2026-02-14 18:34:22	#IND-368177
64	6	8	RQHVODRE	200.00	2026-02-14 18:52:37	t	2026-02-14 18:42:37	2026-02-14 18:43:04	#IND-729176
65	5	44	LF6PIT47	25.00	2026-02-15 14:40:59	t	2026-02-15 14:30:59	2026-02-15 14:31:54	#IND-498241
66	5	58	96TAOZGT	2000.00	2026-02-16 04:05:56	f	2026-02-16 03:55:56	2026-02-16 03:55:56	#IND-872382
67	5	18	RAQITXQ0	25.00	2026-02-16 11:45:13	f	2026-02-16 11:35:13	2026-02-16 11:40:52	#IND-787265
68	5	18	EBSGYSMQ	25.00	2026-02-16 11:59:50	f	2026-02-16 11:49:50	2026-02-16 11:49:50	#IND-629920
69	5	18	PYOYLLBC	25.00	2026-02-16 12:25:08	t	2026-02-16 12:15:08	2026-02-16 12:15:15	#IND-864461
70	5	18	NQKL0Z3P	25.00	2026-02-16 12:31:42	t	2026-02-16 12:21:42	2026-02-16 12:21:48	#IND-150357
71	5	18	83REZESB	25.00	2026-02-16 12:38:55	t	2026-02-16 12:28:55	2026-02-16 12:29:00	#IND-510250
72	5	18	0D3ZH4KJ	50.00	2026-02-16 13:06:17	t	2026-02-16 12:56:17	2026-02-16 12:56:23	#IND-517678
73	5	18	TZY2I8E3	58.00	2026-02-16 13:18:38	t	2026-02-16 13:08:38	2026-02-16 13:08:46	#IND-611969
74	5	18	IYT4NHXD	588.00	2026-02-16 13:24:18	t	2026-02-16 13:14:18	2026-02-16 13:14:23	#IND-037137
75	5	18	TB5EH6H5	50.00	2026-02-16 13:24:45	t	2026-02-16 13:14:45	2026-02-16 13:14:50	#IND-945062
76	6	41	9GMUH216	2000.00	2026-02-16 13:50:09	f	2026-02-16 13:40:09	2026-02-16 13:40:09	#IND-250758
77	5	41	FW7F7JAR	2000.00	2026-02-16 14:11:42	t	2026-02-16 14:01:42	2026-02-16 14:03:36	#IND-212327
78	5	64	VJALDN5Y	20.00	2026-02-16 15:02:15	t	2026-02-16 14:52:15	2026-02-16 14:56:01	#IND-558802
79	5	66	O8UEDT4L	100.00	2026-02-16 15:27:37	f	2026-02-16 15:17:37	2026-02-16 15:17:37	#IND-708056
80	7	66	TDLX4YXN	1000.00	2026-02-16 15:29:02	t	2026-02-16 15:19:02	2026-02-16 15:22:05	#IND-178575
81	12	66	XSLA8MAU	3000.00	2026-02-16 15:39:20	f	2026-02-16 15:29:20	2026-02-16 15:29:20	#IND-589995
82	15	41	TWUBMVWL	1000.00	2026-02-16 16:01:39	t	2026-02-16 15:51:39	2026-02-16 15:53:13	#IND-524824
83	16	41	MK3Y8ZOG	0.00	2026-02-16 17:23:48	f	2026-02-16 17:13:48	2026-02-16 17:13:48	#IND-794489
84	4	64	RIXBNQJO	500.00	2026-02-17 09:50:05	t	2026-02-17 09:40:05	2026-02-17 09:41:25	#IND-286830
85	4	64	E9YCU3LH	889.00	2026-02-17 09:57:27	f	2026-02-17 09:47:27	2026-02-17 09:47:27	#IND-745929
86	21	64	HISJSWT9	280.00	2026-02-17 10:05:16	f	2026-02-17 09:55:16	2026-02-17 09:55:16	#IND-340707
87	5	41	DC7P1NGA	2000.00	2026-02-21 17:25:42	t	2026-02-21 17:15:42	2026-02-21 17:17:18	#IND-814481
88	5	41	WO2UHD0N	2000.00	2026-02-21 17:37:52	t	2026-02-21 17:27:52	2026-02-21 17:30:09	#IND-152824
89	7	75	T53OQCI1	39.55	2026-02-22 15:54:22	f	2026-02-22 15:44:22	2026-02-22 15:44:47	#IND-675928
90	13	75	FJAPML4K	44.00	2026-02-22 15:55:03	f	2026-02-22 15:45:03	2026-02-22 15:45:21	#IND-109623
91	5	75	HGSPEKH9	66.00	2026-02-22 16:06:54	f	2026-02-22 15:56:54	2026-02-22 15:56:54	#IND-402008
92	19	78	AV9POAZP	0.00	2026-05-02 10:56:45	f	2026-05-02 10:46:45	2026-05-02 10:46:45	#IND-491625
93	23	85	PK5S4LKR	120.00	2026-05-02 11:07:54	f	2026-05-02 10:57:54	2026-05-02 10:57:54	#IND-026013
94	24	85	CMWSCTC9	200.00	2026-05-02 14:40:01	t	2026-05-02 14:30:01	2026-05-02 14:31:07	#IND-294011
95	13	85	AKBFXNEH	300.00	2026-05-02 14:46:28	t	2026-05-02 14:36:28	2026-05-02 14:37:00	#IND-328141
97	23	85	WN6WHNFN	2000.00	2026-05-02 14:51:13	f	2026-05-02 14:41:13	2026-05-02 14:41:13	#IND-139780
98	24	85	SZIKH1K7	250.00	2026-05-02 14:51:24	t	2026-05-02 14:41:24	2026-05-02 14:42:35	#IND-479615
99	24	78	DKCMYA40	30.00	2026-05-02 14:54:00	f	2026-05-02 14:44:00	2026-05-02 14:44:16	#IND-757238
96	19	78	1JSDFIUJ	50.00	2026-05-02 14:50:06	f	2026-05-02 14:40:06	2026-05-02 14:44:26	#IND-415831
100	5	66	QMHMS7G8	81.00	2026-05-02 17:49:14	f	2026-05-02 17:39:14	2026-05-02 17:39:14	#IND-342535
101	5	66	QMHOTQPT	100.00	2026-05-03 07:20:26	t	2026-05-03 07:10:26	2026-05-03 07:10:55	#IND-069170
102	25	66	IOWCQZUH	200.00	2026-05-03 07:36:58	t	2026-05-03 07:26:58	2026-05-03 07:28:34	#IND-112792
103	25	66	XXJS7WOC	200.00	2026-05-03 07:41:15	t	2026-05-03 07:31:15	2026-05-03 07:31:27	#IND-642715
104	23	85	MIAXVVH7	2000.00	2026-05-03 10:03:16	t	2026-05-03 09:53:16	2026-05-03 09:53:28	#IND-072964
105	5	85	30VWIA5P	2000.00	2026-05-03 10:19:37	t	2026-05-03 10:09:37	2026-05-03 10:09:43	#IND-030874
106	5	85	U1WHQD3Z	5000.00	2026-05-03 11:31:13	t	2026-05-03 11:21:13	2026-05-03 11:22:01	#IND-059422
107	25	85	G4QQVNY7	500.00	2026-05-03 11:35:37	t	2026-05-03 11:25:37	2026-05-03 11:26:45	#IND-992719
108	32	66	O66CQ5AV	200.00	2026-05-03 19:44:44	t	2026-05-03 19:34:44	2026-05-03 19:35:15	#IND-959919
109	35	90	XMNHZKDC	65.00	2026-05-04 12:12:47	t	2026-05-04 12:02:47	2026-05-04 12:03:04	#IND-103958
\.


--
-- Data for Name: voucher_redemptions; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.voucher_redemptions (id, voucher_id, user_id, vendor_user_id, bill_amount, redeemed_at, created_at, updated_at, deleted_at, voucher_title, offer_type, discount_value, per_piece_price, qr_code_string, amount_saved, order_number) FROM stdin;
1	4	5	4	1000.00	2026-02-04 07:49:41	2026-02-04 07:49:41	2026-02-04 07:49:41	\N	Gold Edition – Chicken Zinger & Fries	percentage	30.00	\N	SQRPKAR0	300.00	\N
2	5	5	4	1000.00	2026-02-04 07:51:18	2026-02-04 07:51:18	2026-02-04 07:51:18	\N	20% off All in One Bucket	fixed	80.00	\N	CZSYP6RH	80.00	\N
3	6	5	4	100.00	2026-02-04 07:52:31	2026-02-04 07:52:31	2026-02-04 07:52:31	\N	All Chicken Box	buy_one_get_one	\N	9.99	BWDXCJ1F	9.99	\N
4	6	5	4	100.00	2026-02-04 07:53:33	2026-02-04 07:53:33	2026-02-04 07:53:33	\N	All Chicken Box	buy_one_get_one	\N	10.00	FCV1YRQB	10.00	\N
5	7	5	4	100.00	2026-02-04 08:20:25	2026-02-04 08:20:25	2026-02-04 08:20:25	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	VCQNOJ3H	10.00	\N
6	7	5	4	1000.00	2026-02-05 10:00:36	2026-02-05 10:00:36	2026-02-05 10:00:36	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	VUZJCGZU	10.00	#IND-912581
7	7	11	11	1000.00	2026-02-07 08:38:12	2026-02-07 08:38:12	2026-02-07 08:38:12	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	HZ0BASB6	10.00	#IND-173370
8	1	11	11	1000.00	2026-02-07 08:38:45	2026-02-07 08:38:45	2026-02-07 08:38:45	\N	first one	fixed	50.00	\N	DIZVY4FU	50.00	#IND-398565
9	7	44	4	255.00	2026-02-12 17:13:25	2026-02-12 17:13:25	2026-02-12 17:13:25	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	RGYDXYOE	10.00	#IND-369696
10	7	44	4	200.00	2026-02-12 17:35:58	2026-02-12 17:35:58	2026-02-12 17:35:58	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	AOBJA13E	10.00	#IND-387499
11	6	44	4	200.00	2026-02-12 17:41:50	2026-02-12 17:41:50	2026-02-12 17:41:50	\N	All Chicken Box	buy_one_get_one	\N	10.00	W7QGLXMG	10.00	#IND-101363
12	6	44	4	500.00	2026-02-12 17:49:58	2026-02-12 17:49:58	2026-02-12 17:49:58	\N	All Chicken Box	buy_one_get_one	\N	10.00	IMIRAJJB	10.00	#IND-114219
13	6	44	4	555.00	2026-02-12 17:50:37	2026-02-12 17:50:37	2026-02-12 17:50:37	\N	All Chicken Box	buy_one_get_one	\N	10.00	9YTCTTRK	10.00	#IND-467774
14	7	44	4	555.00	2026-02-12 17:53:21	2026-02-12 17:53:21	2026-02-12 17:53:21	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	Z00D65V8	10.00	#IND-375764
15	7	44	4	555.00	2026-02-12 17:53:59	2026-02-12 17:53:59	2026-02-12 17:53:59	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	0DMTOU1N	10.00	#IND-889698
16	5	44	4	555.00	2026-02-12 17:56:22	2026-02-12 17:56:22	2026-02-12 17:56:22	\N	20% off All in One Bucket	fixed	80.00	\N	XXFFFPAB	80.00	#IND-975892
17	7	44	4	50.00	2026-02-12 17:59:54	2026-02-12 17:59:54	2026-02-12 17:59:54	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	WXVMYEZY	10.00	#IND-595111
18	7	44	4	555.00	2026-02-12 18:05:43	2026-02-12 18:05:43	2026-02-12 18:05:43	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	A4JHRILM	10.00	#IND-298666
19	7	44	4	25.00	2026-02-12 18:06:20	2026-02-12 18:06:20	2026-02-12 18:06:20	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	OGG9RV6Y	10.00	#IND-300651
20	7	44	4	255.00	2026-02-12 18:08:36	2026-02-12 18:08:36	2026-02-12 18:08:36	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	CXPVEGQB	10.00	#IND-919620
21	7	44	4	55.00	2026-02-12 18:08:49	2026-02-12 18:08:49	2026-02-12 18:08:49	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	MSIJSBTD	10.00	#IND-781813
22	7	44	4	255.00	2026-02-12 18:09:39	2026-02-12 18:09:39	2026-02-12 18:09:39	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	BM5O0SBN	10.00	#IND-566421
23	5	44	4	25.00	2026-02-12 18:28:56	2026-02-12 18:28:56	2026-02-12 18:28:56	\N	20% off All in One Bucket	fixed	80.00	\N	A7SGXIDL	25.00	#IND-095009
24	5	44	4	50.00	2026-02-12 18:29:19	2026-02-12 18:29:19	2026-02-12 18:29:19	\N	20% off All in One Bucket	fixed	80.00	\N	OF72QWHM	50.00	#IND-630573
25	6	44	4	25.00	2026-02-12 18:29:41	2026-02-12 18:29:41	2026-02-12 18:29:41	\N	All Chicken Box	buy_one_get_one	\N	10.00	LR9KIK2U	10.00	#IND-509527
26	5	44	4	20.00	2026-02-12 19:21:28	2026-02-12 19:21:28	2026-02-12 19:21:28	\N	20% off All in One Bucket	fixed	80.00	\N	46AEP6HP	20.00	#IND-831573
27	7	8	4	2000.00	2026-02-12 20:01:21	2026-02-12 20:01:21	2026-02-12 20:01:21	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	3GMYAUEV	10.00	#IND-240837
28	7	44	4	25.00	2026-02-13 12:38:29	2026-02-13 12:38:29	2026-02-13 12:38:29	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	BLUKRR1K	10.00	#IND-546946
29	6	44	4	25.00	2026-02-13 12:52:11	2026-02-13 12:52:11	2026-02-13 12:52:11	\N	All Chicken Box	buy_one_get_one	\N	10.00	KUJC8WMX	10.00	#IND-982950
30	6	44	4	25.00	2026-02-13 13:12:54	2026-02-13 13:12:54	2026-02-13 13:12:54	\N	All Chicken Box	buy_one_get_one	\N	10.00	AVTB2KBH	10.00	#IND-341168
31	7	8	4	1000.00	2026-02-13 23:21:26	2026-02-13 23:21:26	2026-02-13 23:21:26	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	IKKX2WPR	10.00	#IND-806995
32	6	8	51	2000.00	2026-02-14 00:06:24	2026-02-14 00:06:24	2026-02-14 00:06:24	\N	All Chicken Box	buy_one_get_one	\N	10.00	VR7P9MOC	10.00	#IND-025235
34	7	54	51	1000.00	2026-02-14 17:15:50	2026-02-14 17:15:50	2026-02-14 17:15:50	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	VLVZCQU0	10.00	#IND-364669
35	6	54	51	100.00	2026-02-14 17:47:53	2026-02-14 17:47:53	2026-02-14 17:47:53	\N	All Chicken Box	buy_one_get_one	\N	10.00	MZMWV2ZE	10.00	#IND-781311
36	7	54	51	250.00	2026-02-14 17:52:32	2026-02-14 17:52:32	2026-02-14 17:52:32	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	NLBVRJ2K	10.00	#IND-197691
37	4	8	4	2000.00	2026-02-14 18:32:18	2026-02-14 18:32:18	2026-02-14 18:32:18	\N	Gold Edition – Chicken Zinger & Fries	percentage	30.00	\N	PTFKKDDX	600.00	#IND-017846
38	6	8	4	2000.00	2026-02-14 18:34:22	2026-02-14 18:34:22	2026-02-14 18:34:22	\N	All Chicken Box	buy_one_get_one	\N	10.00	SOHE1DMD	10.00	#IND-368177
39	6	8	4	200.00	2026-02-14 18:43:04	2026-02-14 18:43:04	2026-02-14 18:43:04	\N	All Chicken Box	buy_one_get_one	\N	10.00	RQHVODRE	10.00	#IND-729176
40	5	44	49	25.00	2026-02-15 14:31:54	2026-02-15 14:31:54	2026-02-15 14:31:54	\N	20% off All in One Bucket	fixed	80.00	\N	LF6PIT47	25.00	#IND-498241
41	5	18	49	25.00	2026-02-16 12:15:15	2026-02-16 12:15:15	2026-02-16 12:15:15	\N	20% off All in One Bucket	fixed	80.00	\N	PYOYLLBC	25.00	#IND-864461
42	5	18	49	25.00	2026-02-16 12:21:48	2026-02-16 12:21:48	2026-02-16 12:21:48	\N	20% off All in One Bucket	fixed	80.00	\N	NQKL0Z3P	25.00	#IND-150357
43	5	18	49	25.00	2026-02-16 12:29:00	2026-02-16 12:29:00	2026-02-16 12:29:00	\N	20% off All in One Bucket	fixed	80.00	\N	83REZESB	25.00	#IND-510250
44	5	18	49	50.00	2026-02-16 12:56:23	2026-02-16 12:56:23	2026-02-16 12:56:23	\N	20% off All in One Bucket	fixed	80.00	\N	0D3ZH4KJ	50.00	#IND-517678
45	5	18	49	58.00	2026-02-16 13:08:46	2026-02-16 13:08:46	2026-02-16 13:08:46	\N	20% off All in One Bucket	fixed	80.00	\N	TZY2I8E3	58.00	#IND-611969
46	5	18	49	588.00	2026-02-16 13:14:23	2026-02-16 13:14:23	2026-02-16 13:14:23	\N	20% off All in One Bucket	fixed	80.00	\N	IYT4NHXD	80.00	#IND-037137
47	5	18	49	50.00	2026-02-16 13:14:50	2026-02-16 13:14:50	2026-02-16 13:14:50	\N	20% off All in One Bucket	fixed	80.00	\N	TB5EH6H5	50.00	#IND-945062
48	5	41	4	2000.00	2026-02-16 14:03:36	2026-02-16 14:03:36	2026-02-16 14:03:36	\N	20% off All in One Bucket	fixed	80.00	\N	FW7F7JAR	80.00	#IND-212327
49	5	64	4	20.00	2026-02-16 14:56:01	2026-02-16 14:56:01	2026-02-16 14:56:01	\N	80 off All in One Bucket	fixed	80.00	\N	VJALDN5Y	20.00	#IND-558802
50	7	66	4	1000.00	2026-02-16 15:22:05	2026-02-16 15:22:05	2026-02-16 15:22:05	\N	Classic Zinger Box BTGO	buy_two_get_one	\N	10.00	TDLX4YXN	10.00	#IND-178575
51	15	41	68	1000.00	2026-02-16 15:53:13	2026-02-16 15:53:13	2026-02-16 15:53:13	\N	50 % Off for Baskin Robbins Chocolate	percentage	49.98	\N	TWUBMVWL	499.80	#IND-524824
52	4	64	4	500.00	2026-02-17 09:41:25	2026-02-17 09:41:25	2026-02-17 09:41:25	\N	Gold Edition – Chicken Zinger & Fries	percentage	30.00	\N	RIXBNQJO	150.00	#IND-286830
53	5	41	4	2000.00	2026-02-21 17:17:18	2026-02-21 17:17:18	2026-02-21 17:17:18	\N	80 off All in One Bucket	fixed	80.00	\N	DC7P1NGA	80.00	#IND-814481
54	5	41	4	2000.00	2026-02-21 17:30:09	2026-02-21 17:30:09	2026-02-21 17:30:09	\N	80 off All in One Bucket	fixed	80.00	\N	WO2UHD0N	80.00	#IND-152824
55	24	85	4	200.00	2026-05-02 14:31:07	2026-05-02 14:31:07	2026-05-02 14:31:07	\N	40 Off Kentucky Fried Chicken	fixed	30.00	\N	CMWSCTC9	30.00	#IND-294011
56	13	85	4	300.00	2026-05-02 14:37:00	2026-05-02 14:37:00	2026-05-02 14:37:00	\N	Buddy Meal	percentage	40.00	\N	AKBFXNEH	120.00	#IND-328141
57	24	85	4	250.00	2026-05-02 14:42:35	2026-05-02 14:42:35	2026-05-02 14:42:35	\N	40 Off Kentucky Fried Chicken	fixed	30.00	\N	SZIKH1K7	30.00	#IND-479615
58	5	66	4	100.00	2026-05-03 07:10:55	2026-05-03 07:10:55	2026-05-03 07:10:55	\N	80 off All in One Bucket	fixed	80.00	\N	QMHOTQPT	80.00	#IND-069170
59	25	66	4	200.00	2026-05-03 07:28:34	2026-05-03 07:28:34	2026-05-03 07:28:34	\N	Dinner Meal Buyone GetOne	buy_one_get_one	\N	100.00	IOWCQZUH	100.00	#IND-112792
60	25	66	4	200.00	2026-05-03 07:31:27	2026-05-03 07:31:27	2026-05-03 07:31:27	\N	Dinner Meal Buyone GetOne	buy_one_get_one	\N	100.00	XXJS7WOC	100.00	#IND-642715
61	23	85	4	2000.00	2026-05-03 09:53:28	2026-05-03 09:53:28	2026-05-03 09:53:28	\N	'Chizza': Pizza on a fried chicken base	percentage	50.00	\N	MIAXVVH7	1000.00	#IND-072964
62	5	85	4	2000.00	2026-05-03 10:09:43	2026-05-03 10:09:43	2026-05-03 10:09:43	\N	80 off All in One Bucket	fixed	80.00	\N	30VWIA5P	80.00	#IND-030874
63	5	85	4	5000.00	2026-05-03 11:22:01	2026-05-03 11:22:01	2026-05-03 11:22:01	\N	80 off All in One Bucket	fixed	80.00	\N	U1WHQD3Z	80.00	#IND-059422
64	25	85	4	500.00	2026-05-03 11:26:45	2026-05-03 11:26:45	2026-05-03 11:26:45	\N	Dinner Meal Buyone GetOne	buy_one_get_one	\N	100.00	G4QQVNY7	100.00	#IND-992719
65	32	66	4	200.00	2026-05-03 19:35:15	2026-05-03 19:35:15	2026-05-03 19:35:15	\N	Buyone Get One	buy_one_get_one	\N	199.00	O66CQ5AV	199.00	#IND-959919
66	35	90	4	65.00	2026-05-04 12:03:04	2026-05-04 12:03:04	2026-05-04 12:03:04	\N	60 % off	percentage	60.00	\N	XMNHZKDC	39.00	#IND-103958
\.


--
-- Data for Name: vouchers; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.vouchers (id, user_id, vendor_detail_id, title, description, terms_and_conditions, offer_type, discount_value, total_count, used_count, expiry_date, status, created_by, updated_by, created_at, updated_at, deleted_at, image, per_piece_price, is_trending, is_featured, voucher_limit_type, per_user_limit, start_date, min_validity_months, average_saving_amount) FROM stdin;
14	2	1	Dinner Date Night	With a stay at Clayton Hotel Galway in Galway (Doughiska), you'll be a 5-minute drive from Galway Race Course and 6 minutes from Shop Street. This hotel is 3.5 mi (5.6 km) from Galway Harbour and 3.8 mi (6.1 km) from Galway Cathedral.	The room rates listed are for double occupancy per room unless otherwise stated and exclude tax recovery charges and service fees. The actual booking amount will be charged in USD. See FAQs for more details.	percentage	40.00	19	0	2026-02-28 00:00:00	1	1	1	2026-02-16 14:31:06	2026-02-16 14:34:09	\N	177125226569932a29e2527.jfif	\N	t	t	\N	\N	\N	3	200
7	4	3	Classic Zinger Box BTGO	A deal for Zinger lovers : Get 1 Classic Zinger, 2 Hot Wings, Med Fries, Pepsi PET 475ml	KFC rewards and related coupons are non-transferable and will be applicable only on the registered users.	buy_two_get_one	\N	50	19	2026-02-25 00:00:00	1	1	1	2026-02-01 07:06:08	2026-02-16 15:22:05	\N	17701119066981c3a2df4de.webp	10.00	t	f	\N	\N	\N	3	200
11	33	13	One Night Stay in Ibis London	Stay in one of 63 guestrooms featuring flat-screen televisions. Complimentary wireless internet access keeps you connected, and satellite programming is available for your entertainment. Bathrooms have shower/tub combinations and hair dryers.	The room rates listed are for double occupancy per room unless otherwise stated and exclude tax recovery charges and service fees. The actual booking amount will be charged in USD. See FAQs for more details.	fixed	100.00	10	0	2026-02-28 00:00:00	1	1	1	2026-02-14 07:04:43	2026-02-14 07:06:54	\N	177105268369901e8b35863.webp	\N	t	t	\N	\N	\N	3	200
10	21	5	50% Off on all Items	50% Off on all Items	50% Off on all Items50% Off on all Items50% Off on all Items50% Off on all Items50% Off on all Items	percentage	50.00	10	1	2026-02-28 00:00:00	1	1	\N	2026-02-12 11:42:26	2026-02-14 02:57:54	\N	1770896546698dbca253c57.jpg	\N	t	t	\N	\N	\N	3	200
8	20	4	60-minute Tailored Deep-Tissue or Swedish Massage	Therapist manipulates muscles for tension and pain relief, includes hot stones for enhanced relaxation, holistic aromatherapy available	One 60-Minute Deep-Tissue or Swedish Massage with Free Hot Stones and Pure Massage Oil\r\nOne Couples 60-Minute Deep-Tissue or Swedish Massage with Free Hot Stones and Pure Massage Oil	percentage	40.00	20	0	2026-02-28 00:00:00	1	1	\N	2026-02-08 15:18:11	2026-02-08 15:18:11	\N	17705638916988a9330390e.webp	\N	t	t	\N	\N	\N	3	200
6	4	3	All Chicken Box	A Box with your favorites! Get 1 pc Hot & Crispy, 2 Hot Wings & 1 Chicken	KFC rewards and related coupons are non-transferable and will be applicable only on the registered users.	buy_one_get_one	\N	\N	12	2026-02-28 00:00:00	1	1	1	2026-02-01 07:03:44	2026-02-14 18:43:04	\N	17701119326981c3bc0fd12.webp	10.00	t	t	\N	\N	\N	3	200
9	20	4	Minute Foot Reflexology with Aloe Salt, Body Massage, and Spa Effervescent Foot Bath	The foot bath is known to have real benefits. In fact, soaking your feet in warm water with effervescent or herbal additives can lower cortisol levels.	15 minute head, arm, and hand massage	percentage	45.00	20	0	2026-02-28 00:00:00	1	1	\N	2026-02-08 15:35:42	2026-02-08 15:35:42	\N	17705649426988ad4e5f43d.webp	\N	t	t	\N	\N	\N	3	200
15	67	26	50 % Off for Baskin Robbins Chocolate	Baskin Robbins Chocolate Dutch Chocolate Ice Cream	Baskin Robbins Chocolate	percentage	49.98	30	1	2026-02-28 00:00:00	1	1	\N	2026-02-16 15:49:57	2026-02-16 15:53:13	\N	177125699769933ca53ba8a.webp	\N	t	t	\N	\N	\N	3	200
2	2	1	buy 1 Get 1	asdasd	asdasd	buy_one_get_one	\N	100	0	2026-02-27 00:00:00	0	1	1	2026-01-31 10:20:26	2026-02-12 10:05:31	\N	\N	199.98	f	f	\N	\N	\N	3	200
3	3	2	20 off	asdas	asda	percentage	20.00	\N	0	\N	0	1	1	2026-01-31 14:50:06	2026-02-12 10:05:47	\N	\N	\N	f	f	\N	\N	\N	3	200
1	2	1	first one	deacad	dasdas	fixed	50.00	\N	1	\N	0	1	1	2026-01-31 10:19:36	2026-02-12 10:06:34	\N	\N	\N	f	f	\N	\N	\N	3	200
16	69	27	20 % Off on all item	20 % Off on all item	20 % Off on all item	percentage	20.00	30	0	2026-02-28 00:00:00	1	1	1	2026-02-16 16:56:54	2026-02-16 17:13:15	\N	17712619946993502adb6d1.webp	\N	t	t	\N	\N	\N	3	200
17	69	27	37% Off on Automotive Window Tinting	Choose a window tinting package for your car to help reduce UV exposure, keep your upholstery looking like new, shatterproof your windows, increase security, privacy, and safety, and reduce heat. We use premium quality Window Tints and offer a lifetime warranty !	Promotional value expires 180 days after purchase. Amount paid never expires. Limit 3 per person, may buy 1 additional as gift(s). May be repurchased every 30 days. Appointment required,	percentage	37.00	60	0	2026-02-28 00:00:00	1	1	\N	2026-02-16 17:33:30	2026-02-16 17:33:30	\N	1771263210699354eaa5ea0.webp	\N	t	t	\N	\N	\N	3	200
12	33	13	ibis Beaune Centre	A stay at ibis Beaune Centre places you in the heart of Beaune, within a 5-minute walk of Domaine Debray and Marche Aux Vins Winery. This hotel is 0.2 mi (0.4 km) from Hospices de Beaune and 0.5 mi (0.7 km) from Edmond Fallot La Moutarderie.	The room rates listed are for double occupancy per room unless otherwise stated and exclude tax recovery charges and service fees. The actual booking amount will be charged in USD. See FAQs for more details.	percentage	30.00	30	0	2026-04-29 00:00:00	1	1	1	2026-02-14 07:13:46	2026-04-27 09:40:01	\N	1771053226699020aacd05f.jfif	\N	t	t	\N	\N	\N	3	200
18	70	28	Enjoy a luxurious stay at Courtyard by Marriott Hotel	Conveniently located near Downtown, the hotel features an outdoor pool, a bar, and a fitness room	48-hour cancellation notice required prior to check-in or reservation is non-refundable; reservations made within cancellation window are non-refundable	percentage	29.99	23	0	2026-08-28 00:00:00	0	1	1	2026-02-16 17:56:01	2026-05-01 09:58:09	\N	177762948969f4793179659.jpg	\N	f	f	total	\N	2026-05-02	3	200
13	4	3	Buddy Meal	Share 2 Classic Chicken Zingers & a Medium Popcorn in this delightful combo for 2	Medium Popcorn in this delightful combo for 2	percentage	40.00	20	1	2026-09-17 00:00:00	1	1	1	2026-02-16 09:34:56	2026-05-02 14:37:00	\N	177773247369f60b7928aa3.jpg	\N	t	t	per_user	1	2026-05-15	3	200
5	4	3	80 off All in One Bucket	1 Leg, 1 Hot & Crispy, 2 Wings, 2 Strips, 1 Zinger Fillet, 3 Dips & Pepsi PET 475ml	KFC rewards and related coupons are non-transferable and will be applicable only on the registered users.	fixed	80.00	20	20	2026-11-03 00:00:00	1	1	1	2026-02-01 07:01:36	2026-05-03 11:22:01	\N	177774349469f63686ae3ee.jpg	\N	t	t	per_user	10	2026-05-02	3	200
4	4	3	Gold Edition – Chicken Zinger & Fries	Enjoy New Cheesy Chicken Zinger & Reg Fries	KFC rewards and related coupons are non-transferable and will be applicable only on the registered users	percentage	30.00	20	3	2026-02-28 00:00:00	1	1	1	2026-02-01 06:55:18	2026-02-17 09:41:25	\N	17701119806981c3ec5d189.jpg	\N	t	t	\N	\N	\N	3	200
22	80	32	20 % off	Description	Terms & Conditions	percentage	20.00	120	0	2026-10-14 00:00:00	1	1	1	2026-04-30 10:41:04	2026-05-02 09:35:30	\N	177754566469f331c08bb2e.jpg	\N	f	f	total	\N	2026-05-07	3	200
21	72	30	Oh My Goodness Soul Eatery, Up To 55% Off	Craving comfort food? Soul food has you covered with flavors that truly satisfy. Picture tender oxtails or a generous helping of salmon—just a taste of the delicious dishes waiting for you. Dig into hearty meals that deliver warmth, flavor, and pure satisfaction in every bite.	Cannot be combined with any other offers, discounts, promotions or specials; Please tip generously on the full voucher value/amount	percentage	54.99	23	0	2027-02-28 00:00:00	1	1	1	2026-02-16 19:17:02	2026-05-02 09:36:10	\N	177763068569f47ddd39306.jpg	\N	t	t	total	\N	2026-05-15	3	200
19	70	28	Stay with Modern Amenities at Marriot	This stylish hotel, located a block from Chicago's famed Magnificent Mile and just half a mile from the Chicago Riverwalk, blends fashion with function. Rooms feature sleek, neutral furnishings, wood floors, and crisp white linens. Amenities include complimentary WiFi, USB ports, workspaces, a fitness center, and a heated indoor pool.	24-hour cancellation notice required prior to check-in or reservation is non-refundable; reservations made within cancellation window are non-refundable	percentage	60.00	20	0	2026-10-31 00:00:00	1	1	1	2026-02-16 18:07:54	2026-05-02 09:51:00	\N	177763084769f47e7f21cd6.jpg	\N	f	f	per_user	12	2026-05-29	3	200
20	71	29	20% Off Botox at Pure Med Spa: 20 or 40 Units	Say goodbye to wrinkles and hello to a more confident, vibrant self with our amazing Botox Deal! Let's redefine aging as an exciting journey with our special offer! Step into a realm of beauty where every smile is smoother and every look more luminous.	Promotional value expires 120 days after purchase. Amount paid never expires.	percentage	20.00	20	0	2026-11-27 00:00:00	0	1	1	2026-02-16 18:23:53	2026-05-01 10:23:23	\N	177763100369f47f1b1e027.jpg	\N	f	f	total	\N	2026-05-01	3	200
32	4	3	Buyone Get One	Buyone Get One	Buyone Get One	buy_one_get_one	\N	20	1	2026-12-04 00:00:00	1	1	\N	2026-05-03 19:18:16	2026-05-03 19:35:15	\N	177783589669f79f78bc02e.jpg	199.00	t	t	total	\N	2026-05-04	3	399
24	4	3	40 Off Kentucky Fried Chicken	It means the birds will have more space, natural light and can perch and flap their wings.	It means the birds will have more space, natural light and can perch	fixed	30.00	30	2	2026-12-15 00:00:00	1	1	\N	2026-05-02 12:02:34	2026-05-02 14:42:35	\N	177772335469f5e7da6395d.jpg	\N	t	t	total	\N	2026-05-02	3	200
26	4	3	Festival offer Kentucky Fried Chicken	Kentucky Fried Chicken is bringing back a fan-favorite from the 1990s	Terms and conditions  Kentucky Fried Chicken is bringing back a fan-favorite from the 1990s	buy_one_get_one	\N	100	0	2026-11-04 00:00:00	1	4	1	2026-05-03 12:32:49	2026-05-03 12:54:11	\N	177781156969f7407103eab.webp	200.00	t	t	total	\N	2026-05-03	3	300
23	4	3	'Chizza': Pizza on a fried chicken base	We’ve all been there - maybe it’s late and you’ve had a few drinks, maybe it’s Saturday evening, maybe you just feel like indulging,	Chizza is as of yet unavailable in the UK, but could that change after its successful launch in Singapore	percentage	50.00	\N	1	2026-10-31 00:00:00	1	1	\N	2026-05-02 10:51:54	2026-05-03 09:53:28	\N	177771911369f5d749e23be.jpg	\N	t	t	per_user	1	2026-05-02	3	200
25	4	3	Dinner Meal Buyone GetOne	Dinner Meal	Dinner Meal terms	buy_one_get_one	\N	\N	3	2026-11-03 00:00:00	1	1	\N	2026-05-02 19:08:10	2026-05-03 11:26:45	\N	177774889069f64b9a70995.jpg	100.00	t	t	per_user	2	2026-05-03	3	200
27	4	3	Festival Offer 50%	Want to taste amazing KFC or Kentucky Fried Chicken even if you are a vegetarian? Then, you might get lucky soon to enjoy the”Vegetarian Fried Chicken.”	Want to taste amazing KFC or Kentucky Fried Chicken even if you are a vegetarian? Then, you might get lucky soon to enjoy the”Vegetarian Fried Chicken.”  terms	percentage	50.00	2	0	2026-11-04 00:00:00	1	4	1	2026-05-03 14:57:33	2026-05-03 15:01:48	\N	177782025369f7625d71077.jpg	\N	t	t	total	\N	2026-05-03	3	99
28	4	3	By one Get One	Want to taste amazing KFC or Kentucky Fried Chicken even if you are a vegetarian? Then, you might get lucky soon to enjoy the”Vegetarian Fried Chicken.” Yes! you heard that right	Want to taste amazing KFC or Kentucky Fried Chicken even if you are a vegetarian? Then, you might get lucky soon to enjoy the”Vegetarian Fried Chicken.” Yes! you heard that right	percentage	19.98	\N	0	2026-12-04 00:00:00	1	1	\N	2026-05-03 15:08:27	2026-05-03 15:08:27	\N	177782090669f764ead2f99.jpg	\N	t	t	total	\N	2026-05-03	3	100
29	4	3	Test Dev	Test Des	Test Terms	buy_two_get_one	\N	50	0	2026-08-05 00:00:00	1	1	1	2026-05-03 15:36:43	2026-05-03 16:28:27	\N	177782260269f76b8adf82b.png	40.00	t	t	total	\N	2026-05-03	3	18
30	4	3	Test Title	Test Title	Test Terms	percentage	20.00	50	0	2026-08-03 00:00:00	1	1	\N	2026-05-03 16:30:57	2026-05-03 16:30:57	\N	177782585769f77841bc54c.png	\N	t	t	total	\N	2026-05-03	3	200
31	4	3	Test Two	Description Test Two	Teserms Test	percentage	40.00	50	0	2026-08-03 00:00:00	1	1	\N	2026-05-03 16:52:09	2026-05-03 16:52:09	\N	177782712969f77d3939e49.png	\N	t	t	total	\N	2026-05-03	3	200
33	88	34	20 % off on weekend	The days are colder, lunch is getting more expensive, and the pressure to start the year strong often runs headfirst into reality. Self-improvement and restrictions run in tandem	The days are colder, lunch is getting more expensive, and the pressure to start the year strong often runs headfirst into reality. Self-improvement and restrictions run in tandem	percentage	20.00	100	0	2026-11-05 00:00:00	1	88	\N	2026-05-04 04:01:57	2026-05-04 04:01:57	\N	177786731769f81a3537bd1.jpg	\N	f	f	total	\N	2026-05-04	3	200
34	88	34	20 % off for family pack	20 % off for family pack	20 % off for family pack	percentage	19.99	200	0	2026-11-05 00:00:00	1	1	\N	2026-05-04 04:06:43	2026-05-04 04:06:43	\N	177786760369f81b533b659.jfif	\N	t	t	total	\N	2026-05-04	3	199
35	4	3	60 % off	df sdgsdgsdgsdgs	dgdgdg sdgsd gsdgsg	percentage	60.00	100	1	2026-12-05 00:00:00	1	1	\N	2026-05-04 11:33:44	2026-05-04 12:03:04	\N	177789442469f88418195de.jpg	\N	t	t	per_user	4	2026-05-04	3	299
\.


--
-- Name: admin_activity_logs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.admin_activity_logs_id_seq', 177, true);


--
-- Name: banners_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.banners_id_seq', 2, true);


--
-- Name: business_types_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.business_types_id_seq', 4, true);


--
-- Name: categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.categories_id_seq', 14, true);


--
-- Name: cms_pages_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.cms_pages_id_seq', 15, true);


--
-- Name: contact_us_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.contact_us_id_seq', 12, true);


--
-- Name: countries_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.countries_id_seq', 242, true);


--
-- Name: failed_jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.failed_jobs_id_seq', 1, false);


--
-- Name: faqs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.faqs_id_seq', 12, true);


--
-- Name: food_hygiene_ratings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.food_hygiene_ratings_id_seq', 2, true);


--
-- Name: home_section_vouchers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.home_section_vouchers_id_seq', 28, true);


--
-- Name: home_sections_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.home_sections_id_seq', 3, true);


--
-- Name: jobs_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.jobs_id_seq', 1, false);


--
-- Name: membership_plan_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.membership_plan_categories_id_seq', 21, true);


--
-- Name: membership_plans_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.membership_plans_id_seq', 3, true);


--
-- Name: membership_purchases_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.membership_purchases_id_seq', 47, true);


--
-- Name: migrations_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.migrations_id_seq', 70, true);


--
-- Name: permissions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.permissions_id_seq', 1, false);


--
-- Name: personal_access_tokens_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.personal_access_tokens_id_seq', 365, true);


--
-- Name: public_notifications_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.public_notifications_id_seq', 17, true);


--
-- Name: roles_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.roles_id_seq', 1, false);


--
-- Name: settings_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.settings_id_seq', 1, true);


--
-- Name: temp_membership_purchases_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.temp_membership_purchases_id_seq', 67, true);


--
-- Name: temp_users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.temp_users_id_seq', 46, true);


--
-- Name: user_notification_preferences_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.user_notification_preferences_id_seq', 19, true);


--
-- Name: users_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.users_id_seq', 93, true);


--
-- Name: vendor_branches_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_branches_id_seq', 27, true);


--
-- Name: vendor_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_categories_id_seq', 50, true);


--
-- Name: vendor_details_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_details_id_seq', 36, true);


--
-- Name: vendor_documents_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_documents_id_seq', 14, true);


--
-- Name: vendor_opening_hours_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vendor_opening_hours_id_seq', 491, true);


--
-- Name: voucher_branches_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_branches_id_seq', 51, true);


--
-- Name: voucher_categories_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_categories_id_seq', 43, true);


--
-- Name: voucher_favorites_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_favorites_id_seq', 150, true);


--
-- Name: voucher_redemption_codes_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_redemption_codes_id_seq', 109, true);


--
-- Name: voucher_redemptions_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.voucher_redemptions_id_seq', 66, true);


--
-- Name: vouchers_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.vouchers_id_seq', 35, true);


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
-- Name: user_notification_preferences user_notification_preferences_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_notification_preferences
    ADD CONSTRAINT user_notification_preferences_pkey PRIMARY KEY (id);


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
-- Name: user_notification_preferences user_notification_preferences_user_id_foreign; Type: FK CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.user_notification_preferences
    ADD CONSTRAINT user_notification_preferences_user_id_foreign FOREIGN KEY (user_id) REFERENCES public.users(id) ON DELETE CASCADE;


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
-- Name: SCHEMA public; Type: ACL; Schema: -; Owner: postgres
--

REVOKE USAGE ON SCHEMA public FROM PUBLIC;
GRANT ALL ON SCHEMA public TO PUBLIC;


--
-- PostgreSQL database dump complete
--

\unrestrict LoLUxXG9kHgGuebHSaTJL3mkdzcaHQFs2HRvFgNgQugZ3zk1Wh01xrh0szN4JY5

