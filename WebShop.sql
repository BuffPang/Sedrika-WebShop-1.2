USE [HOMEPAGE_DBF]
GO

/****** Object:  Table [dbo].[DONATE_SHOP_LOG_TBL]    Script Date: 06.10.2014 14:21:00 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[DONATE_SHOP_LOG_TBL](
	[SEQ] [int] IDENTITY(1,1) NOT NULL,
	[m_idPlayerFrom] [char](7) NOT NULL,
	[m_idPlayerTo] [char](7) NOT NULL,
	[dwGift] [int] NOT NULL,
	[dwItemId] [int] NOT NULL,
	[dwCost] [int] NOT NULL,
	[dwAmount] [int] NOT NULL,
	[DateTime] [datetime] NOT NULL
) ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO

USE [HOMEPAGE_DBF]
GO

/****** Object:  Table [dbo].[DONATE_SHOP_TBL]    Script Date: 06.10.2014 14:21:39 ******/
SET ANSI_NULLS ON
GO

SET QUOTED_IDENTIFIER ON
GO

SET ANSI_PADDING ON
GO

CREATE TABLE [dbo].[DONATE_SHOP_TBL](
	[SEQ] [int] IDENTITY(1,1) NOT NULL,
	[dwCategory] [char](1) NOT NULL,
	[dwItemId] [int] NOT NULL,
	[dwCost] [int] NOT NULL,
	[dwAmount] [int] NOT NULL,
	[dwGender] [int] NOT NULL,
	[dwSale] [int] NOT NULL,
	[dwPurchase] [int] NOT NULL
) ON [PRIMARY]

GO

SET ANSI_PADDING OFF
GO

ALTER TABLE [dbo].[DONATE_SHOP_TBL] ADD  DEFAULT ('0') FOR [dwGender]
GO

ALTER TABLE [dbo].[DONATE_SHOP_TBL] ADD  DEFAULT ('0') FOR [dwSale]
GO

ALTER TABLE [dbo].[DONATE_SHOP_TBL] ADD  DEFAULT ('0') FOR [dwPurchase]
GO


