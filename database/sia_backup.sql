--
-- PostgreSQL database dump
--

\restrict yd0eRJVhv562AvzYHFfmXYGSriMn8GHc4br13Ygw0GTpCaeL6S55nRmDgyzTAcw

-- Dumped from database version 14.24 (Ubuntu 14.24-0ubuntu0.22.04.1)
-- Dumped by pg_dump version 14.24 (Ubuntu 14.24-0ubuntu0.22.04.1)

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
-- Name: akademik; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA akademik;


ALTER SCHEMA akademik OWNER TO postgres;

--
-- Name: kepegawaian; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA kepegawaian;


ALTER SCHEMA kepegawaian OWNER TO postgres;

--
-- Name: keuangan; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA keuangan;


ALTER SCHEMA keuangan OWNER TO postgres;

--
-- Name: perpustakaan; Type: SCHEMA; Schema: -; Owner: postgres
--

CREATE SCHEMA perpustakaan;


ALTER SCHEMA perpustakaan OWNER TO postgres;

SET default_tablespace = '';

SET default_table_access_method = heap;

--
-- Name: krs; Type: TABLE; Schema: akademik; Owner: postgres
--

CREATE TABLE akademik.krs (
    id_krs integer NOT NULL,
    nim character(10) NOT NULL,
    kode_mk character(6) NOT NULL,
    semester integer NOT NULL,
    nilai integer,
    CONSTRAINT krs_nilai_check CHECK (((nilai >= 0) AND (nilai <= 100)))
);


ALTER TABLE akademik.krs OWNER TO postgres;

SET default_tablespace = ts_data;

--
-- Name: mahasiswa; Type: TABLE; Schema: akademik; Owner: postgres; Tablespace: ts_data
--

CREATE TABLE akademik.mahasiswa (
    nim character(10) NOT NULL,
    nama character varying(100) NOT NULL,
    angkatan integer NOT NULL,
    email character varying(100),
    status character varying(10) DEFAULT 'aktif'::character varying,
    no_telepon character varying(15)
);


ALTER TABLE akademik.mahasiswa OWNER TO postgres;

SET default_tablespace = '';

--
-- Name: mata_kuliah; Type: TABLE; Schema: akademik; Owner: postgres
--

CREATE TABLE akademik.mata_kuliah (
    kode_mk character(6) NOT NULL,
    nama_mk character varying(100) NOT NULL,
    sks integer NOT NULL,
    CONSTRAINT mata_kuliah_sks_check CHECK (((sks >= 1) AND (sks <= 6)))
);


ALTER TABLE akademik.mata_kuliah OWNER TO postgres;

--
-- Name: mahasiswa; Type: TABLE; Schema: public; Owner: postgres
--

CREATE TABLE public.mahasiswa (
    id integer NOT NULL,
    nim character varying(20) NOT NULL,
    nama character varying(100) NOT NULL,
    jurusan character varying(100),
    created_at timestamp without time zone DEFAULT now()
);


ALTER TABLE public.mahasiswa OWNER TO postgres;

--
-- Name: mahasiswa_id_seq; Type: SEQUENCE; Schema: public; Owner: postgres
--

CREATE SEQUENCE public.mahasiswa_id_seq
    AS integer
    START WITH 1
    INCREMENT BY 1
    NO MINVALUE
    NO MAXVALUE
    CACHE 1;


ALTER TABLE public.mahasiswa_id_seq OWNER TO postgres;

--
-- Name: mahasiswa_id_seq; Type: SEQUENCE OWNED BY; Schema: public; Owner: postgres
--

ALTER SEQUENCE public.mahasiswa_id_seq OWNED BY public.mahasiswa.id;


--
-- Name: mahasiswa id; Type: DEFAULT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mahasiswa ALTER COLUMN id SET DEFAULT nextval('public.mahasiswa_id_seq'::regclass);


--
-- Data for Name: krs; Type: TABLE DATA; Schema: akademik; Owner: postgres
--

COPY akademik.krs (id_krs, nim, kode_mk, semester, nilai) FROM stdin;
1	2405010001	MK0001	3	85
2	2405010001	MK0002	3	78
3	2405010002	MK0001	3	90
5	2405010003	MK0002	1	66
4	2405010002	MK0003	3	82
\.


--
-- Data for Name: mahasiswa; Type: TABLE DATA; Schema: akademik; Owner: postgres
--

COPY akademik.mahasiswa (nim, nama, angkatan, email, status, no_telepon) FROM stdin;
2405010001	Rina Lubis	2024	rina@mail.com	aktif	\N
2405010002	Dani Siregar	2024	dani@mail.com	aktif	\N
2405010003	Eka Putri	2025	eka@mail.com	aktif	\N
2405010004	Fajar Hasibuan	2025	fajar@mail.com	aktif	\N
2405181078	Chelsea	2024	Chelsea@gmail.com	Aktif	08228765889
\.


--
-- Data for Name: mata_kuliah; Type: TABLE DATA; Schema: akademik; Owner: postgres
--

COPY akademik.mata_kuliah (kode_mk, nama_mk, sks) FROM stdin;
MK0001	Basis Data	3
MK0002	Pemrograman Web	3
MK0003	Jaringan Komputer	3
\.


--
-- Data for Name: mahasiswa; Type: TABLE DATA; Schema: public; Owner: postgres
--

COPY public.mahasiswa (id, nim, nama, jurusan, created_at) FROM stdin;
1	2301001	Contoh Mahasiswa	TRPL	2026-12-07 03:04:23.738173
\.


--
-- Name: mahasiswa_id_seq; Type: SEQUENCE SET; Schema: public; Owner: postgres
--

SELECT pg_catalog.setval('public.mahasiswa_id_seq', 1, true);


--
-- Name: krs krs_pkey; Type: CONSTRAINT; Schema: akademik; Owner: postgres
--

ALTER TABLE ONLY akademik.krs
    ADD CONSTRAINT krs_pkey PRIMARY KEY (id_krs);


--
-- Name: mahasiswa mahasiswa_email_key; Type: CONSTRAINT; Schema: akademik; Owner: postgres
--

ALTER TABLE ONLY akademik.mahasiswa
    ADD CONSTRAINT mahasiswa_email_key UNIQUE (email);


--
-- Name: mahasiswa mahasiswa_pkey; Type: CONSTRAINT; Schema: akademik; Owner: postgres
--

ALTER TABLE ONLY akademik.mahasiswa
    ADD CONSTRAINT mahasiswa_pkey PRIMARY KEY (nim);


--
-- Name: mata_kuliah mata_kuliah_pkey; Type: CONSTRAINT; Schema: akademik; Owner: postgres
--

ALTER TABLE ONLY akademik.mata_kuliah
    ADD CONSTRAINT mata_kuliah_pkey PRIMARY KEY (kode_mk);


--
-- Name: mahasiswa mahasiswa_nim_key; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mahasiswa
    ADD CONSTRAINT mahasiswa_nim_key UNIQUE (nim);


--
-- Name: mahasiswa mahasiswa_pkey; Type: CONSTRAINT; Schema: public; Owner: postgres
--

ALTER TABLE ONLY public.mahasiswa
    ADD CONSTRAINT mahasiswa_pkey PRIMARY KEY (id);


--
-- Name: krs krs_kode_mk_fkey; Type: FK CONSTRAINT; Schema: akademik; Owner: postgres
--

ALTER TABLE ONLY akademik.krs
    ADD CONSTRAINT krs_kode_mk_fkey FOREIGN KEY (kode_mk) REFERENCES akademik.mata_kuliah(kode_mk) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: krs krs_nim_fkey; Type: FK CONSTRAINT; Schema: akademik; Owner: postgres
--

ALTER TABLE ONLY akademik.krs
    ADD CONSTRAINT krs_nim_fkey FOREIGN KEY (nim) REFERENCES akademik.mahasiswa(nim) ON UPDATE CASCADE ON DELETE RESTRICT;


--
-- Name: SCHEMA akademik; Type: ACL; Schema: -; Owner: postgres
--

GRANT USAGE ON SCHEMA akademik TO app_akademik;


--
-- Name: SCHEMA public; Type: ACL; Schema: -; Owner: postgres
--

GRANT USAGE ON SCHEMA public TO app_akademik;


--
-- Name: TABLE krs; Type: ACL; Schema: akademik; Owner: postgres
--

GRANT SELECT ON TABLE akademik.krs TO app_akademik;


--
-- Name: TABLE mahasiswa; Type: ACL; Schema: akademik; Owner: postgres
--

GRANT SELECT,INSERT,DELETE,UPDATE ON TABLE akademik.mahasiswa TO app_akademik;


--
-- Name: TABLE mata_kuliah; Type: ACL; Schema: akademik; Owner: postgres
--

GRANT SELECT ON TABLE akademik.mata_kuliah TO app_akademik;


--
-- Name: TABLE mahasiswa; Type: ACL; Schema: public; Owner: postgres
--

GRANT ALL ON TABLE public.mahasiswa TO app_akademik;


--
-- Name: SEQUENCE mahasiswa_id_seq; Type: ACL; Schema: public; Owner: postgres
--

GRANT SELECT,USAGE ON SEQUENCE public.mahasiswa_id_seq TO app_akademik;


--
-- PostgreSQL database dump complete
--

\unrestrict yd0eRJVhv562AvzYHFfmXYGSriMn8GHc4br13Ygw0GTpCaeL6S55nRmDgyzTAcw

