local Players = game:GetService("Players")
local ReplicatedStorage = game:GetService("ReplicatedStorage")
local RunService = game:GetService("RunService")
local UserInputService = game:GetService("UserInputService")

local GameConfig = require(ReplicatedStorage:WaitForChild("Shared"):WaitForChild("GameConfig"))

local TargetController = {}

local player = Players.LocalPlayer
local mouse = player:GetMouse()
local marker
local markerStroke

local function getPower(powerId: string)
	for _, power in GameConfig.Powers do
		if power.Id == powerId then
			return power
		end
	end

	return GameConfig.Powers[1]
end

local function getUsePowerRemote()
	local remotes = ReplicatedStorage:WaitForChild("Remotes")
	return remotes:WaitForChild("UsePower")
end

local function createMarker()
	local part = Instance.new("Part")
	part.Name = "GodlandsTargetMarker"
	part.Anchored = true
	part.CanCollide = false
	part.CanQuery = false
	part.Material = Enum.Material.Neon
	part.Transparency = 0.5
	part.Size = Vector3.new(8, 0.08, 8)
	part.Parent = workspace

	markerStroke = Instance.new("SelectionBox")
	markerStroke.Name = "MarkerStroke"
	markerStroke.Adornee = part
	markerStroke.LineThickness = 0.035
	markerStroke.SurfaceTransparency = 1
	markerStroke.Parent = part

	return part
end

local function isWorldInstance(instance: Instance?)
	if not instance then
		return false
	end

	return instance:FindFirstAncestor("GodlandsWorld") ~= nil
end

local function raycastMouse()
	local camera = workspace.CurrentCamera
	if not camera then
		return nil
	end

	local ray = camera:ScreenPointToRay(mouse.X, mouse.Y)
	local params = RaycastParams.new()
	local exclude = {}
	if marker then
		table.insert(exclude, marker)
	end
	if player.Character then
		table.insert(exclude, player.Character)
	end

	params.FilterType = Enum.RaycastFilterType.Exclude
	params.FilterDescendantsInstances = exclude

	local result = workspace:Raycast(ray.Origin, ray.Direction * 500, params)
	if result and isWorldInstance(result.Instance) then
		return result
	end

	return nil
end

local function updateMarker()
	if not marker then
		marker = createMarker()
	end

	local result = raycastMouse()
	if not result then
		marker.Transparency = 1
		if markerStroke then
			markerStroke.Transparency = 1
		end
		return
	end

	local selectedPowerId = player:GetAttribute("SelectedPower") or GameConfig.Powers[1].Id
	local power = getPower(selectedPowerId)

	marker.Size = Vector3.new(power.Radius * 2, 0.08, power.Radius * 2)
	marker.Color = power.Accent
	marker.CFrame = CFrame.new(result.Position.X, result.Position.Y + 0.18, result.Position.Z)
	marker.Transparency = 0.62

	if markerStroke then
		markerStroke.Color3 = power.Accent
		markerStroke.Transparency = 0.15
	end
end

function TargetController.start()
	local usePowerRemote = getUsePowerRemote()

	RunService:BindToRenderStep("GodlandsTargetMarker", Enum.RenderPriority.Last.Value, updateMarker)

	UserInputService.InputBegan:Connect(function(input, gameProcessed)
		if gameProcessed then
			return
		end

		if input.UserInputType ~= Enum.UserInputType.MouseButton1 then
			return
		end

		local result = raycastMouse()
		if not result then
			return
		end

		local selectedPowerId = player:GetAttribute("SelectedPower") or GameConfig.Powers[1].Id
		usePowerRemote:FireServer(selectedPowerId, result.Position)
	end)
end

return TargetController
