local Players = game:GetService("Players")
local ReplicatedStorage = game:GetService("ReplicatedStorage")
local StarterGui = game:GetService("StarterGui")
local UserInputService = game:GetService("UserInputService")

local GameConfig = require(ReplicatedStorage:WaitForChild("Shared"):WaitForChild("GameConfig"))

local HudController = {}

local player = Players.LocalPlayer
local selectedPowerId = GameConfig.Powers[1].Id
local powerButtons = {}

local palette = {
	Panel = Color3.fromRGB(21, 27, 32),
	PanelSoft = Color3.fromRGB(32, 39, 45),
	Text = Color3.fromRGB(238, 241, 236),
	Muted = Color3.fromRGB(156, 166, 169),
	Stroke = Color3.fromRGB(72, 86, 88),
	Gold = Color3.fromRGB(255, 205, 91),
}

local function addCorner(parent: Instance, radius: number)
	local corner = Instance.new("UICorner")
	corner.CornerRadius = UDim.new(0, radius)
	corner.Parent = parent
	return corner
end

local function addStroke(parent: Instance, color: Color3, thickness: number)
	local stroke = Instance.new("UIStroke")
	stroke.Color = color
	stroke.Thickness = thickness
	stroke.Transparency = 0.2
	stroke.Parent = parent
	return stroke
end

local function makeText(parent: Instance, name: string, text: string, size: UDim2, textSize: number, color: Color3, bold: boolean)
	local label = Instance.new("TextLabel")
	label.Name = name
	label.Size = size
	label.BackgroundTransparency = 1
	label.Font = if bold then Enum.Font.GothamBold else Enum.Font.GothamMedium
	label.Text = text
	label.TextSize = textSize
	label.TextColor3 = color
	label.TextXAlignment = Enum.TextXAlignment.Left
	label.TextYAlignment = Enum.TextYAlignment.Center
	label.Parent = parent
	return label
end

local function createStat(parent: Instance, name: string, valueText: string, accent: Color3)
	local stat = Instance.new("Frame")
	stat.Name = name
	stat.Size = UDim2.new(0, 124, 1, 0)
	stat.BackgroundColor3 = palette.PanelSoft
	stat.BackgroundTransparency = 0.04
	stat.Parent = parent

	addCorner(stat, 8)
	addStroke(stat, accent, 1)

	local padding = Instance.new("UIPadding")
	padding.PaddingLeft = UDim.new(0, 12)
	padding.PaddingRight = UDim.new(0, 12)
	padding.Parent = stat

	local label = makeText(stat, "Value", valueText, UDim2.fromScale(1, 1), 14, palette.Text, true)
	label.TextXAlignment = Enum.TextXAlignment.Center
	label.TextStrokeColor3 = Color3.fromRGB(0, 0, 0)
	label.TextStrokeTransparency = 0.7

	return label
end

local function createTopHud(gui: ScreenGui)
	local top = Instance.new("Frame")
	top.Name = "TopHud"
	top.Size = UDim2.new(1, -32, 0, 58)
	top.Position = UDim2.fromOffset(16, 10)
	top.BackgroundTransparency = 1
	top.Parent = gui

	local title = Instance.new("Frame")
	title.Name = "Title"
	title.Size = UDim2.new(0, 238, 1, 0)
	title.BackgroundColor3 = palette.Panel
	title.BackgroundTransparency = 0.03
	title.Parent = top

	addCorner(title, 8)
	addStroke(title, palette.Stroke, 1)

	local titlePadding = Instance.new("UIPadding")
	titlePadding.PaddingLeft = UDim.new(0, 16)
	titlePadding.PaddingRight = UDim.new(0, 14)
	titlePadding.Parent = title

	local nameLabel = makeText(title, "Name", "GODLANDS", UDim2.new(1, 0, 0, 30), 18, palette.Text, true)
	nameLabel.TextStrokeColor3 = Color3.fromRGB(0, 0, 0)
	nameLabel.TextStrokeTransparency = 0.75
	local subtitle = makeText(title, "Mode", "God Mode", UDim2.new(1, 0, 0, 22), 13, palette.Gold, false)
	subtitle.Position = UDim2.fromOffset(0, 29)

	local stats = Instance.new("Frame")
	stats.Name = "Stats"
	stats.AnchorPoint = Vector2.new(1, 0)
	stats.Size = UDim2.new(0, 392, 0, 42)
	stats.Position = UDim2.new(1, 0, 0, 8)
	stats.BackgroundTransparency = 1
	stats.Parent = top

	local layout = Instance.new("UIListLayout")
	layout.FillDirection = Enum.FillDirection.Horizontal
	layout.HorizontalAlignment = Enum.HorizontalAlignment.Right
	layout.VerticalAlignment = Enum.VerticalAlignment.Center
	layout.Padding = UDim.new(0, 10)
	layout.Parent = stats

	local faithLabel = createStat(stats, "Faith", "Faith 0", Color3.fromRGB(255, 205, 91))
	local populationLabel = createStat(stats, "Population", "Pop 0", Color3.fromRGB(105, 214, 132))
	local eraLabel = createStat(stats, "Era", "Era Dawn", Color3.fromRGB(87, 171, 255))

	local function refreshStats()
		faithLabel.Text = "Faith " .. tostring(player:GetAttribute("Faith") or GameConfig.StartingFaith)
		populationLabel.Text = "Pop " .. tostring(player:GetAttribute("Population") or GameConfig.StartingPopulation)
		eraLabel.Text = "Era " .. tostring(player:GetAttribute("Era") or GameConfig.StartingEra)
	end

	player:GetAttributeChangedSignal("Faith"):Connect(refreshStats)
	player:GetAttributeChangedSignal("Population"):Connect(refreshStats)
	player:GetAttributeChangedSignal("Era"):Connect(refreshStats)
	refreshStats()
end

local function applyPowerButtonState(powerId: string)
	for _, power in GameConfig.Powers do
		local button = powerButtons[power.Id]
		if button then
			local selected = power.Id == powerId
			button.BackgroundColor3 = if selected then Color3.fromRGB(35, 44, 41) else palette.PanelSoft
			button.TextColor3 = palette.Text
			button.UIStroke.Color = if selected then power.Accent else palette.Stroke
			button.UIStroke.Transparency = if selected then 0.02 else 0.35
			button.UIStroke.Thickness = if selected then 2 else 1

			local accent = button:FindFirstChild("Accent")
			if accent and accent:IsA("Frame") then
				accent.BackgroundTransparency = if selected then 0 else 0.35
			end
		end
	end
end

local function selectPower(power)
	selectedPowerId = power.Id
	player:SetAttribute("SelectedPower", selectedPowerId)
	applyPowerButtonState(selectedPowerId)
end

local function createPowerBar(gui: ScreenGui)
	local bar = Instance.new("Frame")
	bar.Name = "PowerBar"
	bar.AnchorPoint = Vector2.new(0.5, 1)
	bar.Size = UDim2.new(0.86, 0, 0, 88)
	bar.Position = UDim2.new(0.5, 0, 1, -22)
	bar.BackgroundColor3 = palette.Panel
	bar.BackgroundTransparency = 0.03
	bar.Parent = gui

	addCorner(bar, 8)
	addStroke(bar, palette.Stroke, 1)

	local sizeConstraint = Instance.new("UISizeConstraint")
	sizeConstraint.MinSize = Vector2.new(360, 88)
	sizeConstraint.MaxSize = Vector2.new(720, 88)
	sizeConstraint.Parent = bar

	local padding = Instance.new("UIPadding")
	padding.PaddingTop = UDim.new(0, 12)
	padding.PaddingBottom = UDim.new(0, 12)
	padding.PaddingLeft = UDim.new(0, 12)
	padding.PaddingRight = UDim.new(0, 12)
	padding.Parent = bar

	local layout = Instance.new("UIGridLayout")
	layout.FillDirection = Enum.FillDirection.Horizontal
	layout.HorizontalAlignment = Enum.HorizontalAlignment.Center
	layout.VerticalAlignment = Enum.VerticalAlignment.Center
	layout.SortOrder = Enum.SortOrder.LayoutOrder
	layout.CellPadding = UDim2.fromOffset(8, 0)
	layout.CellSize = UDim2.new(0.25, -8, 1, 0)
	layout.Parent = bar

	for index, power in GameConfig.Powers do
		local button = Instance.new("TextButton")
		button.Name = power.Id
		button.LayoutOrder = index
		button.BackgroundColor3 = palette.PanelSoft
		button.AutoButtonColor = false
		button.Font = Enum.Font.GothamBold
		button.Text = ""
		button.TextSize = 1
		button.TextColor3 = palette.Text
		button.Parent = bar

		addCorner(button, 8)
		addStroke(button, palette.Stroke, 1)

		local accent = Instance.new("Frame")
		accent.Name = "Accent"
		accent.Size = UDim2.new(1, 0, 0, 4)
		accent.Position = UDim2.fromScale(0, 0)
		accent.BackgroundColor3 = power.Accent
		accent.BorderSizePixel = 0
		accent.Parent = button

		local accentCorner = Instance.new("UICorner")
		accentCorner.CornerRadius = UDim.new(0, 8)
		accentCorner.Parent = accent

		local keyLabel = makeText(button, "Key", tostring(index), UDim2.new(0, 28, 0, 24), 13, power.Accent, true)
		keyLabel.Position = UDim2.fromOffset(12, 14)
		keyLabel.TextXAlignment = Enum.TextXAlignment.Center
		keyLabel.ZIndex = 3

		local keyBg = Instance.new("Frame")
		keyBg.Name = "KeyBg"
		keyBg.Size = UDim2.fromOffset(28, 24)
		keyBg.Position = UDim2.fromOffset(12, 14)
		keyBg.BackgroundColor3 = Color3.fromRGB(13, 17, 20)
		keyBg.ZIndex = 2
		keyBg.Parent = button
		addCorner(keyBg, 6)

		local nameLabel = makeText(button, "Name", power.Label, UDim2.new(1, -56, 0, 26), 15, palette.Text, true)
		nameLabel.Position = UDim2.fromOffset(48, 12)
		nameLabel.TextXAlignment = Enum.TextXAlignment.Left
		nameLabel.TextStrokeColor3 = Color3.fromRGB(0, 0, 0)
		nameLabel.TextStrokeTransparency = 0.7

		local costLabel = makeText(button, "Cost", "Faith " .. tostring(power.Cost), UDim2.new(1, -56, 0, 20), 12, palette.Muted, false)
		costLabel.Position = UDim2.fromOffset(48, 38)
		costLabel.TextXAlignment = Enum.TextXAlignment.Left

		button.Activated:Connect(function()
			selectPower(power)
		end)

		powerButtons[power.Id] = button
	end

	applyPowerButtonState(selectedPowerId)
end

local function bindKeyboardShortcuts()
	UserInputService.InputBegan:Connect(function(input, gameProcessed)
		if gameProcessed then
			return
		end

		for _, power in GameConfig.Powers do
			if input.KeyCode == power.KeyCode then
				selectPower(power)
				return
			end
		end
	end)
end

function HudController.start()
	pcall(function()
		StarterGui:SetCoreGuiEnabled(Enum.CoreGuiType.Backpack, false)
		StarterGui:SetCoreGuiEnabled(Enum.CoreGuiType.Health, false)
		StarterGui:SetCoreGuiEnabled(Enum.CoreGuiType.PlayerList, false)
	end)

	local playerGui = player:WaitForChild("PlayerGui")
	local existing = playerGui:FindFirstChild("GodlandsHud")
	if existing then
		existing:Destroy()
	end

	local gui = Instance.new("ScreenGui")
	gui.Name = "GodlandsHud"
	gui.IgnoreGuiInset = false
	gui.ResetOnSpawn = false
	gui.ZIndexBehavior = Enum.ZIndexBehavior.Sibling
	gui.Parent = playerGui

	player:SetAttribute("SelectedPower", selectedPowerId)
	createTopHud(gui)
	createPowerBar(gui)
	bindKeyboardShortcuts()
end

return HudController
